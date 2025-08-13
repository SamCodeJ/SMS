<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Grade;
use App\Models\Timetable;
use App\Models\AuditTrail;
use App\Models\ClassSubject;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Communication;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role->slug;

        // Get message data for dashboard
        $messageData = $this->getMessageData($user);

        // Return role-specific dashboard view
        switch ($role) {
            case 'super_admin':
                return redirect()->route('admin.dashboard');
            case 'teacher':
            case 'subject_teacher':
            case 'class_teacher':
                return $this->teacherDashboard($messageData);
            case 'student':
                return $this->studentDashboard($messageData);
            case 'parent':
                return $this->parentDashboard($messageData);
            default:
                return view('dashboard', compact('messageData'));
        }
    }

    /**
     * Get message data for dashboard display
     */
    private function getMessageData($user)
    {
        // Get unread message count
        $unreadCount = Message::whereHas('conversation', function ($query) use ($user) {
            $query->whereJsonContains('participants', $user->id);
        })
        ->where('sender_id', '!=', $user->id)
        ->where('is_read', false)
        ->count();

        // Get recent conversations
        $recentConversations = Conversation::whereJsonContains('participants', $user->id)
            ->with(['messages' => function ($query) {
                $query->latest()->limit(1)->with('sender');
            }])
            ->whereHas('messages')
            ->orderBy('last_message_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent communications/announcements
        $recentCommunications = Communication::where('school_id', $user->school_id)
            ->where('is_published', true)
            ->where(function ($query) use ($user) {
                $query->where('target_audience', 'all')
                    ->orWhere('target_audience', $user->hasRole('student') ? 'students' : 
                              ($user->hasRole('parent') ? 'parents' : 'teachers'))
                    ->orWhereJsonContains('target_users', $user->id);
            })
            ->with('sender')
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'unread_count' => $unreadCount,
            'recent_conversations' => $recentConversations,
            'recent_communications' => $recentCommunications,
            'user_role' => $this->getUserRoleForDashboard($user),
        ];
    }

    /**
     * Teacher dashboard with message data
     */
    private function teacherDashboard($messageData = null)
    {
        $teacher = Auth::user();
        
        // Get teacher's statistics
        $totalStudents = Student::whereHas('schoolClass', function($query) use ($teacher) {
            $query->where('class_teacher_id', $teacher->id);
        })->count();

        $totalClasses = SchoolClass::where('class_teacher_id', $teacher->id)->count();

        $pendingGrades = Grade::whereHas('subject', function($query) use ($teacher) {
            $query->whereHas('classSubjects', function($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        })->whereNull('grade')->count();

        $todayClasses = Timetable::whereHas('subject', function($query) use ($teacher) {
            $query->whereHas('classSubjects', function($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        })->whereDate('date', Carbon::today())->count();

        // Get today's schedule
        $todaySchedule = Timetable::with(['subject', 'schoolClass'])
            ->whereHas('subject', function($query) use ($teacher) {
                $query->whereHas('classSubjects', function($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id);
                });
            })
            ->whereDate('date', Carbon::today())
            ->orderBy('start_time')
            ->get();

        // Get recent activities
        $recentActivities = AuditTrail::where('user_id', $teacher->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.teacher', compact(
            'totalStudents',
            'totalClasses', 
            'pendingGrades',
            'todayClasses',
            'todaySchedule',
            'recentActivities',
            'messageData'
        ));
    }

    /**
     * Student dashboard with message data
     */
    private function studentDashboard($messageData = null)
    {
        return view('dashboards.student', compact('messageData'));
    }

    /**
     * Parent dashboard with message data
     */
    private function parentDashboard($messageData = null)
    {
        return view('dashboards.parent', compact('messageData'));
    }

    /**
     * Get user role for dashboard component
     */
    private function getUserRoleForDashboard($user)
    {
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            return 'admin';
        } elseif ($user->hasRole('student')) {
            return 'student';
        } elseif ($user->hasRole('parent')) {
            return 'parent';
        } elseif ($user->hasAnyRole(['teacher', 'class_teacher', 'subject_teacher'])) {
            return 'teacher';
        }
        
        return 'admin'; // Default fallback
    }
} 