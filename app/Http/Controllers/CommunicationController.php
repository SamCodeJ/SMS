<?php

namespace App\Http\Controllers;

use App\Models\Communication;
use App\Models\User;
use App\Models\SchoolClass;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CommunicationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of communications.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Communication::with(['sender', 'school'])
            ->where('school_id', $user->school_id);

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        // Filter for user's communications
        if (!$user->hasRole('super_admin')) {
            $query->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere(function ($subQ) use ($user) {
                      $subQ->active()
                           ->forUser($user->id);
                  });
            });
        }

        $communications = $query->orderBy('created_at', 'desc')
                               ->paginate(15);

        return view('communications.index', compact('communications'));
    }

    /**
     * Show the form for creating a new communication.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get available target options based on user role
        $targetOptions = $this->getTargetOptions($user);
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        
        return view('communications.create', compact('targetOptions', 'classes'));
    }

    /**
     * Store a newly created communication.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:announcement,notice,reminder,emergency,event',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|string',
            'target_classes' => 'nullable|array',
            'target_users' => 'nullable|array',
            'expires_at' => 'nullable|date|after:today',
            'scheduled_at' => 'nullable|date|after:now',
            'attachments.*' => 'file|max:10240', // 10MB max per file
            'send_email' => 'boolean',
            'send_sms' => 'boolean',
            'requires_acknowledgment' => 'boolean',
        ]);

        $user = Auth::user();
        
        // Handle file attachments
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('communication-attachments/' . date('Y/m'), 'public');
                $attachments[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'file_name' => basename($path),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ];
            }
        }

        // Determine if should be published immediately or scheduled
        $isPublished = !$request->filled('scheduled_at');
        $publishedAt = $isPublished ? now() : null;

        $communication = Communication::create([
            'sender_id' => $user->id,
            'school_id' => $user->school_id,
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'priority' => $request->priority,
            'target_audience' => $request->target_audience,
            'target_classes' => $request->target_classes,
            'target_users' => $request->target_users,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
            'expires_at' => $request->expires_at,
            'scheduled_at' => $request->scheduled_at,
            'attachments' => $attachments,
            'requires_acknowledgment' => $request->boolean('requires_acknowledgment'),
            'send_email' => $request->boolean('send_email', true),
            'send_sms' => $request->boolean('send_sms', false),
        ]);

        // Send notifications if published immediately
        if ($isPublished) {
            $this->notificationService->sendCommunicationNotifications($communication);
        }

        // Determine the correct redirect route based on user role
        $user = auth()->user();
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            $redirectRoute = 'admin.communications.index';
        } elseif ($user->hasAnyRole(['teacher', 'class_teacher', 'subject_teacher'])) {
            $redirectRoute = 'teacher.communications.index';
        } elseif ($user->hasRole('parent')) {
            $redirectRoute = 'parent.communications.index';
        } elseif ($user->hasRole('student')) {
            $redirectRoute = 'student.communications.index';
        } else {
            $redirectRoute = 'dashboard';
        }

        return redirect()->route($redirectRoute)
                        ->with('success', $isPublished ? 'Communication sent successfully!' : 'Communication scheduled successfully!');
    }

    /**
     * Display the specified communication.
     */
    public function show(Communication $communication)
    {
        $user = Auth::user();

        // Check if user can view this communication
        if (!$this->canViewCommunication($user, $communication)) {
            abort(403, 'You do not have permission to view this communication.');
        }

        $communication->load(['sender', 'acknowledgments.user']);
        
        // Check if user has acknowledged this communication
        $userAcknowledgment = $communication->acknowledgments()
                                          ->where('user_id', $user->id)
                                          ->first();

        // Determine the correct view based on user role
        $viewName = 'communications.show'; // Default fallback
        
        if ($user->hasRole('super_admin')) {
            $viewName = 'admin.communications.show';
        } elseif ($user->hasAnyRole(['class_teacher', 'subject_teacher'])) {
            $viewName = 'teacher.communications.show';
        } elseif ($user->hasRole('parent')) {
            $viewName = 'parent.communications.show';
        } elseif ($user->hasRole('student')) {
            $viewName = 'student.communications.show';
        }

        return view($viewName, compact('communication', 'userAcknowledgment'));
    }

    /**
     * Acknowledge a communication.
     */
    public function acknowledge(Request $request, Communication $communication)
    {
        $user = Auth::user();

        // Check if user can acknowledge this communication
        if (!$this->canViewCommunication($user, $communication)) {
            abort(403, 'You do not have permission to acknowledge this communication.');
        }

        // Check if communication requires acknowledgment
        if (!$communication->requires_acknowledgment) {
            return back()->with('error', 'This communication does not require acknowledgment.');
        }

        // Create or update acknowledgment
        $communication->acknowledgments()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'acknowledged_at' => now(),
                'response' => $request->input('response'),
            ]
        );

        return back()->with('success', 'Communication acknowledged successfully!');
    }

    /**
     * Get target options based on user role.
     */
    protected function getTargetOptions(User $user): array
    {
        $options = [];

        if ($user->hasRole('super_admin')) {
            $options = [
                'all' => 'Everyone',
                'all_students' => 'All Students',
                'all_teachers' => 'All Teachers',
                'all_parents' => 'All Parents',
                'specific_class' => 'Specific Classes',
                'specific_users' => 'Specific Users',
            ];
        } elseif ($user->hasAnyRole(['class_teacher', 'subject_teacher'])) {
            $options = [
                'all_students' => 'All Students',
                'all_parents' => 'All Parents',
                'specific_class' => 'My Classes',
                'specific_users' => 'Specific Users',
            ];
        } else {
            $options = [
                'specific_users' => 'Specific Users',
            ];
        }

        return $options;
    }

    /**
     * Check if user can view a communication.
     */
    protected function canViewCommunication(User $user, Communication $communication): bool
    {
        // Super admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Sender can always view
        if ($communication->sender_id === $user->id) {
            return true;
        }

        // Check if user is in target audience
        if (!$communication->is_published || !$communication->isActive()) {
            return false;
        }

        // Check specific targeting
        if ($communication->target_users && in_array($user->id, $communication->target_users)) {
            return true;
        }

        // Check audience targeting
        switch ($communication->target_audience) {
            case 'all':
                return true;
                
            case 'all_students':
                return $user->hasRole('student');
                
            case 'all_teachers':
                return $user->hasAnyRole(['class_teacher', 'subject_teacher']);
                
            case 'all_parents':
                return $user->hasRole('parent');
                
            case 'specific_class':
                if ($communication->target_classes) {
                    // Check if user is a student in target classes
                    if ($user->hasRole('student') && $user->student && in_array($user->student->class_id, $communication->target_classes)) {
                        return true;
                    }
                    // Check if user is a parent of students in target classes
                    if ($user->hasRole('parent') && $user->children) {
                        $childClassIds = $user->children->pluck('class_id')->toArray();
                        return !empty(array_intersect($childClassIds, $communication->target_classes));
                    }
                }
                break;
        }

        return false;
    }

    // ==================== ADMIN METHODS ====================

    /**
     * Display communications for super admin.
     */
    public function adminIndex(Request $request)
    {
        $user = Auth::user();
        $query = Communication::with(['sender', 'school', 'acknowledgments'])
            ->where('school_id', $user->school_id);

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        if ($request->has('sender') && $request->sender !== 'all') {
            $query->where('sender_id', $request->sender);
        }

        if ($request->has('status')) {
            switch ($request->status) {
                case 'published':
                    $query->where('is_published', true);
                    break;
                case 'draft':
                    $query->where('is_published', false);
                    break;
                case 'expired':
                    $query->where('expires_at', '<', now());
                    break;
                case 'scheduled':
                    $query->scheduled();
                    break;
            }
        }

        $communications = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get statistics for admin dashboard
        $stats = [
            'total' => Communication::where('school_id', $user->school_id)->count(),
            'published' => Communication::where('school_id', $user->school_id)->where('is_published', true)->count(),
            'draft' => Communication::where('school_id', $user->school_id)->where('is_published', false)->count(),
            'requiring_acknowledgment' => Communication::where('school_id', $user->school_id)->where('requires_acknowledgment', true)->count(),
        ];

        return view('admin.communications.index', compact('communications', 'stats'));
    }

    /**
     * Create bulk communications for admin.
     */
    public function bulkCreate()
    {
        $user = Auth::user();
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        $users = User::where('school_id', $user->school_id)->with('role')->get();
        
        return view('admin.communications.bulk-create', compact('classes', 'users'));
    }

    /**
     * Send bulk communications.
     */
    public function bulkSend(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:announcement,notice,reminder,emergency,event',
            'priority' => 'required|in:low,normal,high,urgent',
            'recipients' => 'required|array',
            'recipients.*' => 'exists:users,id',
        ]);

        $user = Auth::user();
        $successCount = 0;

        foreach ($request->recipients as $recipientId) {
            try {
                $communication = Communication::create([
                    'sender_id' => $user->id,
                    'school_id' => $user->school_id,
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type,
                    'priority' => $request->priority,
                    'target_audience' => 'specific_users',
                    'target_users' => [$recipientId],
                    'is_published' => true,
                    'published_at' => now(),
                    'send_email' => $request->boolean('send_email', true),
                    'send_sms' => $request->boolean('send_sms', false),
                ]);

                $this->notificationService->sendCommunicationNotifications($communication);
                $successCount++;
            } catch (\Exception $e) {
                // Log error but continue with other recipients
                \Log::error("Failed to send bulk communication to user {$recipientId}: " . $e->getMessage());
            }
        }

        return redirect()->route('admin.communications.index')
                        ->with('success', "Bulk communication sent successfully to {$successCount} recipients!");
    }

    /**
     * Communication analytics for admin.
     */
    public function analyticsIndex()
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        // Get communication statistics
        $stats = [
            'total_sent' => Communication::where('school_id', $schoolId)->where('is_published', true)->count(),
            'total_acknowledgments' => \DB::table('communication_acknowledgments')
                ->join('communications', 'communication_acknowledgments.communication_id', '=', 'communications.id')
                ->where('communications.school_id', $schoolId)
                ->count(),
            'avg_acknowledgment_rate' => $this->getAverageAcknowledgmentRate($schoolId),
            'recent_activity' => Communication::where('school_id', $schoolId)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        // Get recent communications
        $recentCommunications = Communication::where('school_id', $schoolId)
            ->with(['sender', 'acknowledgments'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.communications.analytics', compact('stats', 'recentCommunications'));
    }

    /**
     * Engagement analytics for admin.
     */
    public function engagementAnalytics()
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        // Get engagement data by role
        $engagementByRole = \DB::table('communication_acknowledgments')
            ->join('communications', 'communication_acknowledgments.communication_id', '=', 'communications.id')
            ->join('users', 'communication_acknowledgments.user_id', '=', 'users.id')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('communications.school_id', $schoolId)
            ->select('roles.name as role_name', \DB::raw('count(*) as acknowledgment_count'))
            ->groupBy('roles.name')
            ->get();

        return view('admin.communications.engagement', compact('engagementByRole'));
    }

    // ==================== TEACHER METHODS ====================

    /**
     * Display communications for teachers.
     */
    public function teacherIndex(Request $request)
    {
        $user = Auth::user();
        $query = Communication::with(['sender', 'school'])
            ->where('school_id', $user->school_id)
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere(function ($subQ) use ($user) {
                      $subQ->active()
                           ->where(function ($targetQ) use ($user) {
                               $targetQ->where('target_audience', 'all')
                                       ->orWhere('target_audience', 'all_teachers')
                                       ->orWhereJsonContains('target_users', $user->id);
                           });
                  });
            });

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        $communications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('teacher.communications.index', compact('communications'));
    }

    /**
     * Create communication form for teachers.
     */
    public function teacherCreate()
    {
        $user = Auth::user();
        $targetOptions = $this->getTargetOptions($user);
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        
        return view('teacher.communications.create', compact('targetOptions', 'classes'));
    }

    /**
     * Store communication for teachers.
     */
    public function teacherStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:announcement,notice,reminder,event',
            'priority' => 'required|in:low,normal,high',
            'target_audience' => 'required|string',
            'target_classes' => 'nullable|array',
            'target_users' => 'nullable|array',
        ]);

        $user = Auth::user();

        $communication = Communication::create([
            'sender_id' => $user->id,
            'school_id' => $user->school_id,
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'priority' => $request->priority,
            'target_audience' => $request->target_audience,
            'target_classes' => $request->target_classes,
            'target_users' => $request->target_users,
            'is_published' => true,
            'published_at' => now(),
            'send_email' => $request->boolean('send_email', true),
            'send_sms' => $request->boolean('send_sms', false),
        ]);

        $this->notificationService->sendCommunicationNotifications($communication);

        return redirect()->route('teacher.communications.index')
                        ->with('success', 'Communication sent successfully!');
    }

    /**
     * Show the form for editing a communication (teacher).
     */
    public function teacherEdit(Communication $communication)
    {
        $user = Auth::user();
        
        // Check if user can edit this communication
        if ($communication->sender_id !== $user->id) {
            abort(403, 'You can only edit your own communications.');
        }

        $targetOptions = $this->getTargetOptions($user);
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        
        return view('teacher.communications.edit', compact('communication', 'targetOptions', 'classes'));
    }

    /**
     * Update communication (teacher).
     */
    public function teacherUpdate(Request $request, Communication $communication)
    {
        $user = Auth::user();
        
        // Check if user can edit this communication
        if ($communication->sender_id !== $user->id) {
            abort(403, 'You can only edit your own communications.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:announcement,notice,reminder,event',
            'priority' => 'required|in:low,normal,high',
            'target_audience' => 'required|string',
            'target_classes' => 'nullable|array',
            'target_users' => 'nullable|array',
        ]);

        $communication->update([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'priority' => $request->priority,
            'target_audience' => $request->target_audience,
            'target_classes' => $request->target_classes,
            'target_users' => $request->target_users,
            'send_email' => $request->boolean('send_email', true),
            'send_sms' => $request->boolean('send_sms', false),
        ]);

        return redirect()->route('teacher.communications.index')
                        ->with('success', 'Communication updated successfully!');
    }

    /**
     * Delete communication (teacher).
     */
    public function teacherDestroy(Communication $communication)
    {
        $user = Auth::user();
        
        // Check if user can delete this communication
        if ($communication->sender_id !== $user->id) {
            abort(403, 'You can only delete your own communications.');
        }

        $communication->delete();

        return redirect()->route('teacher.communications.index')
                        ->with('success', 'Communication deleted successfully!');
    }

    /**
     * Create class message for teachers.
     */
    public function createClassMessage()
    {
        $user = Auth::user();
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        
        return view('teacher.communications.class-message', compact('classes'));
    }

    /**
     * Store class message for teachers.
     */
    public function storeClassMessage(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'class_id' => 'required|exists:school_classes,id',
            'include_parents' => 'boolean',
        ]);

        $user = Auth::user();
        $targetAudience = $request->boolean('include_parents') ? 'specific_class_and_parents' : 'specific_class';

        $communication = Communication::create([
            'sender_id' => $user->id,
            'school_id' => $user->school_id,
            'title' => $request->title,
            'message' => $request->message,
            'type' => 'announcement',
            'priority' => 'normal',
            'target_audience' => $targetAudience,
            'target_classes' => [$request->class_id],
            'is_published' => true,
            'published_at' => now(),
            'send_email' => true,
        ]);

        $this->notificationService->sendCommunicationNotifications($communication);

        return redirect()->route('teacher.communications.index')
                        ->with('success', 'Class message sent successfully!');
    }

    // ==================== PARENT METHODS ====================

    /**
     * Display communications for parents.
     */
    public function parentIndex(Request $request)
    {
        $user = Auth::user();
        $query = Communication::with(['sender', 'school'])
            ->where('school_id', $user->school_id)
            ->active()
            ->where(function ($q) use ($user) {
                $q->where('target_audience', 'all')
                  ->orWhere('target_audience', 'all_parents')
                  ->orWhereJsonContains('target_users', $user->id);

                // Include class-specific messages for parent's children
                if ($user->children && $user->children->count() > 0) {
                    $childrenClassIds = $user->children->pluck('class_id')->toArray();
                    $q->orWhere(function ($classQ) use ($childrenClassIds) {
                        $classQ->where('target_audience', 'specific_class');
                        foreach ($childrenClassIds as $classId) {
                            $classQ->orWhereJsonContains('target_classes', $classId);
                        }
                    });
                }
            });

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $communications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('parent.communications.index', compact('communications'));
    }

    /**
     * Create communication form for parents.
     */
    public function parentCreate()
    {
        $user = Auth::user();
        $teachers = User::where('school_id', $user->school_id)
                       ->whereHas('role', function ($q) {
                           $q->whereIn('slug', ['class_teacher', 'subject_teacher']);
                       })
                       ->get();
        
        return view('parent.communications.create', compact('teachers'));
    }

    /**
     * Store communication for parents.
     */
    public function parentStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target_teachers' => 'required|array',
            'target_teachers.*' => 'exists:users,id',
        ]);

        $user = Auth::user();

        $communication = Communication::create([
            'sender_id' => $user->id,
            'school_id' => $user->school_id,
            'title' => $request->title,
            'message' => $request->message,
            'type' => 'message',
            'priority' => 'normal',
            'target_audience' => 'specific_users',
            'target_users' => $request->target_teachers,
            'is_published' => true,
            'published_at' => now(),
            'send_email' => true,
        ]);

        $this->notificationService->sendCommunicationNotifications($communication);

        return redirect()->route('parent.communications.index')
                        ->with('success', 'Message sent to teachers successfully!');
    }

    // ==================== STUDENT METHODS ====================

    /**
     * Display communications for students.
     */
    public function studentIndex(Request $request)
    {
        $user = Auth::user();
        $query = Communication::with(['sender', 'school'])
            ->where('school_id', $user->school_id)
            ->active()
            ->where(function ($q) use ($user) {
                $q->where('target_audience', 'all')
                  ->orWhere('target_audience', 'all_students')
                  ->orWhereJsonContains('target_users', $user->id);

                // Include class-specific messages if student has a class
                if ($user->student && $user->student->class_id) {
                    $q->orWhere(function ($classQ) use ($user) {
                        $classQ->where('target_audience', 'specific_class')
                               ->whereJsonContains('target_classes', $user->student->class_id);
                    });
                }
            });

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $communications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('student.communications.index', compact('communications'));
    }

    // ==================== SHARED METHODS ====================

    /**
     * Edit communication.
     */
    public function edit(Communication $communication)
    {
        $user = Auth::user();

        // Check if user can edit this communication
        if ($communication->sender_id !== $user->id && !$user->hasRole('super_admin')) {
            abort(403, 'You do not have permission to edit this communication.');
        }

        $targetOptions = $this->getTargetOptions($user);
        $classes = SchoolClass::where('school_id', $user->school_id)->get();
        
        return view('communications.edit', compact('communication', 'targetOptions', 'classes'));
    }

    /**
     * Update communication.
     */
    public function update(Request $request, Communication $communication)
    {
        $user = Auth::user();

        // Check if user can edit this communication
        if ($communication->sender_id !== $user->id && !$user->hasRole('super_admin')) {
            abort(403, 'You do not have permission to edit this communication.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:announcement,notice,reminder,emergency,event',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|string',
            'target_classes' => 'nullable|array',
            'target_users' => 'nullable|array',
            'expires_at' => 'nullable|date|after:today',
        ]);

        $communication->update([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'priority' => $request->priority,
            'target_audience' => $request->target_audience,
            'target_classes' => $request->target_classes,
            'target_users' => $request->target_users,
            'expires_at' => $request->expires_at,
        ]);

        return redirect()->route('communications.show', $communication)
                        ->with('success', 'Communication updated successfully!');
    }

    /**
     * Delete communication.
     */
    public function destroy(Communication $communication)
    {
        $user = Auth::user();

        // Check if user can delete this communication
        if ($communication->sender_id !== $user->id && !$user->hasRole('super_admin')) {
            abort(403, 'You do not have permission to delete this communication.');
        }

        $communication->delete();

        // Determine the correct redirect route based on user role
        $user = auth()->user();
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            $redirectRoute = 'admin.communications.index';
        } elseif ($user->hasAnyRole(['teacher', 'class_teacher', 'subject_teacher'])) {
            $redirectRoute = 'teacher.communications.index';
        } elseif ($user->hasRole('parent')) {
            $redirectRoute = 'parent.communications.index';
        } elseif ($user->hasRole('student')) {
            $redirectRoute = 'student.communications.index';
        } else {
            $redirectRoute = 'dashboard';
        }

        return redirect()->route($redirectRoute)
                        ->with('success', 'Communication deleted successfully!');
    }

    /**
     * Display announcements for mixed roles.
     */
    public function announcements(Request $request)
    {
        $user = Auth::user();
        $communications = Communication::where('school_id', $user->school_id)
            ->where('type', 'announcement')
            ->active()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('communications.announcements', compact('communications'));
    }

    // ==================== HELPER METHODS ====================

    /**
     * Get average acknowledgment rate for school.
     */
    private function getAverageAcknowledgmentRate($schoolId)
    {
        $communications = Communication::where('school_id', $schoolId)
            ->where('requires_acknowledgment', true)
            ->where('is_published', true)
            ->get();

        if ($communications->count() === 0) {
            return 0;
        }

        $totalRate = $communications->sum(function ($communication) {
            return $communication->acknowledgment_rate;
        });

        return round($totalRate / $communications->count(), 2);
    }
}
