<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use App\Services\AuditService;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class TeacherAuthController extends Controller
{
    protected $twoFactorService;

    public function __construct(TwoFactorAuthenticationService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Show the teacher login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.teacher-login');
    }

    /**
     * Handle teacher login with enhanced security.
     */
    public function login(Request $request): RedirectResponse
    {
        $this->validateLogin($request);

        // Rate limiting for teacher logins
        $key = 'teacher-login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        $credentials = $request->only('email', 'password');
        
        // Add teacher role constraint to credentials
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user || !$this->isTeacher($user)) {
            RateLimiter::hit($key);
            
            // Log failed teacher login attempt
            AuditService::logSecurityEvent(
                'teacher_login_failed_invalid_role',
                'Failed teacher login attempt - not a teacher account',
                [
                    'email' => $credentials['email'],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]
            );

            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our teacher records.'],
            ]);
        }

        // Check if teacher account is active
        if (!$user->is_active || ($user->teacher && !$user->teacher->is_active)) {
            RateLimiter::hit($key);
            
            AuditService::logSecurityEvent(
                'teacher_login_failed_inactive',
                'Failed teacher login attempt - inactive account',
                [
                    'user_id' => $user->id,
                    'email' => $credentials['email'],
                    'ip_address' => $request->ip()
                ]
            );

            throw ValidationException::withMessages([
                'email' => ['Your teacher account has been deactivated. Please contact the administrator.'],
            ]);
        }

        // Attempt authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Log successful teacher login
            AuditService::logAuth('teacher_login_success', $user, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'login_time' => now(),
                'teacher_type' => $this->getTeacherType($user)
            ]);

            // Update last login timestamp
            $user->update(['last_login_at' => now()]);
            if ($user->teacher) {
                $user->teacher->update(['last_login_at' => now()]);
            }

            // Check if 2FA is required/enabled
            if ($this->requires2FA($user)) {
                if (!$this->twoFactorService->hasCompleted2FASetup($user)) {
                    return redirect()->route('teacher.2fa.setup')
                        ->with('warning', 'Two-factor authentication is required for teacher accounts.');
                }
                
                // Store user ID for 2FA verification
                Session::put('teacher_2fa_user_id', $user->id);
                Auth::logout(); // Logout until 2FA is verified
                
                return redirect()->route('teacher.2fa.verify')
                    ->with('info', 'Please verify your two-factor authentication code.');
            }

            // Check if this is first login or needs profile completion
            if ($this->needsProfileCompletion($user)) {
                return redirect()->route('teacher.profile.complete')
                    ->with('info', 'Please complete your teacher profile.');
            }

            // Redirect to teacher dashboard with welcome message
            return redirect()->intended(route('teacher.dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        RateLimiter::hit($key);
        
        // Log failed login attempt
        AuditService::logSecurityEvent(
            'teacher_login_failed_credentials',
            'Failed teacher login attempt - invalid credentials',
            [
                'email' => $credentials['email'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]
        );

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    /**
     * Handle teacher 2FA verification.
     */
    public function verify2FA(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|min:6|max:8'
        ]);

        $userId = Session::get('teacher_2fa_user_id');
        if (!$userId) {
            return redirect()->route('teacher.login')
                ->with('error', 'Session expired. Please login again.');
        }

        $user = User::find($userId);
        if (!$user || !$this->isTeacher($user)) {
            Session::forget('teacher_2fa_user_id');
            return redirect()->route('teacher.login')
                ->with('error', 'Invalid session. Please login again.');
        }

        $isValid = $this->twoFactorService->verify($user, $request->code);

        if ($isValid) {
            Session::forget('teacher_2fa_user_id');
            Auth::login($user);
            
            // Store 2FA verification in session
            Session::put('teacher_2fa_verified_' . $user->id, true);
            
            // Log successful 2FA verification
            AuditService::logAuth('teacher_2fa_verified', $user, [
                'method' => strlen($request->code) === 6 ? 'totp' : 'recovery_code',
                'ip_address' => $request->ip()
            ]);

            return redirect()->intended(route('teacher.dashboard'))
                ->with('success', 'Two-factor authentication verified successfully.');
        } else {
            // Log failed 2FA attempt
            AuditService::logSecurityEvent(
                'teacher_2fa_failed',
                'Failed teacher two-factor authentication attempt',
                ['user_id' => $user->id, 'ip_address' => $request->ip()]
            );

            return back()->withErrors([
                'code' => 'Invalid authentication code. Please try again.'
            ]);
        }
    }

    /**
     * Show 2FA verification form for teachers.
     */
    public function show2FAForm(): View
    {
        $userId = Session::get('teacher_2fa_user_id');
        if (!$userId) {
            return redirect()->route('teacher.login')
                ->with('error', 'Session expired. Please login again.');
        }

        return view('auth.teacher-2fa-verify');
    }

    /**
     * Teacher logout with enhanced logging.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        if ($user && $this->isTeacher($user)) {
            // Log teacher logout
            AuditService::logAuth('teacher_logout', $user, [
                'ip_address' => $request->ip(),
                'logout_time' => now(),
                'session_duration' => $user->last_login_at ? 
                    now()->diffInMinutes($user->last_login_at) : null
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Clear teacher-specific session data
        Session::forget([
            'teacher_2fa_verified_' . ($user->id ?? ''),
            'teacher_profile_completed'
        ]);

        return redirect()->route('teacher.login')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Check if user is a teacher.
     */
    protected function isTeacher(User $user): bool
    {
        return $user->isTeacher() || $user->isSubjectTeacher() || $user->isClassTeacher();
    }

    /**
     * Get teacher type for logging.
     */
    protected function getTeacherType(User $user): string
    {
        if ($user->isClassTeacher()) return 'class_teacher';
        if ($user->isSubjectTeacher()) return 'subject_teacher';
        return 'teacher';
    }

    /**
     * Check if 2FA is required for teacher.
     */
    protected function requires2FA(User $user): bool
    {
        // Teachers require 2FA by default for enhanced security
        return true;
    }

    /**
     * Check if teacher needs to complete profile.
     */
    protected function needsProfileCompletion(User $user): bool
    {
        if (!$user->teacher) {
            return true;
        }

        $teacher = $user->teacher;
        
        // Check if essential teacher information is missing
        return empty($teacher->employee_id) || 
               empty($teacher->qualification) || 
               empty($teacher->subject_specialty) ||
               empty($teacher->joining_date);
    }

    /**
     * Validate login request.
     */
    protected function validateLogin(Request $request): void
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    }
} 