<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\MessageEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    protected $notificationService;
    protected $encryptionService;

    public function __construct(NotificationService $notificationService, MessageEncryptionService $encryptionService)
    {
        $this->notificationService = $notificationService;
        $this->encryptionService = $encryptionService;
    }

    /**
     * Display a listing of conversations.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Conversation::forUser($user->id)
                            ->active()
                            ->with(['latestMessage.sender'])
                            ->where('school_id', $user->school_id);

        // Filter by conversation type
        if ($request->has('type') && $request->type !== 'all') {
            $query->ofType($request->type);
        }

        $conversations = $query->orderBy('last_message_at', 'desc')
                              ->paginate(20);

        // Get unread counts for each conversation
        foreach ($conversations as $conversation) {
            $conversation->unread_count = $conversation->getUnreadCountForUser($user->id);
        }

        return view('conversations.index', compact('conversations'));
    }

    /**
     * Show the form for creating a new conversation.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        
        // Get available users to message based on role
        $availableUsers = $this->getAvailableUsers($user);
        
        // If recipient is specified in query parameter
        $recipientId = $request->get('recipient');
        $recipient = $recipientId ? User::find($recipientId) : null;

        return view('conversations.create', compact('availableUsers', 'recipient'));
    }

    /**
     * Store a newly created conversation.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'type' => 'required|in:direct,group,parent_teacher,class_discussion',
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
            'message' => 'required|string|max:10000',
            'is_encrypted' => 'boolean',
            'priority' => 'in:low,normal,high,urgent',
        ]);

        $user = Auth::user();
        $participants = $request->participants;
        
        // Add current user to participants if not already included
        if (!in_array($user->id, $participants)) {
            $participants[] = $user->id;
        }

        // Validate message content
        $messageData = [
            'content' => $request->message,
            'recipients' => $participants,
        ];
        
        $validationErrors = $this->encryptionService->validateMessage($messageData);
        if (!empty($validationErrors)) {
            return back()->withErrors(['message' => implode(', ', $validationErrors)])->withInput();
        }

        // Create conversation
        if ($request->type === 'direct' && count($participants) === 2) {
            // Check if direct conversation already exists
            $existingConversation = Conversation::createDirectConversation(
                $user->id,
                $participants[0] === $user->id ? $participants[1] : $participants[0],
                $user->school_id
            );
            $conversation = $existingConversation;
        } else {
            $conversation = Conversation::create([
                'school_id' => $user->school_id,
                'title' => $request->title,
                'type' => $request->type,
                'participants' => $participants,
                'created_by' => $user->id,
                'is_encrypted' => $request->boolean('is_encrypted'),
            ]);
        }

        // Create initial message
        $messageContent = $this->encryptionService->sanitizeContent($request->message);
        
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'content' => $messageContent,
            'priority' => $request->input('priority', 'normal'),
            'is_encrypted' => $conversation->is_encrypted,
        ]);

        // Send notifications
        $this->notificationService->sendMessageNotifications($message);

        return redirect()->route('conversations.show', $conversation)
                        ->with('success', 'Conversation started successfully!');
    }

    /**
     * Display the specified conversation.
     */
    public function show(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to view this conversation.');
        }

        // Load messages with pagination
        $messages = $conversation->messages()
                                ->with(['sender', 'replyTo.sender', 'messageAttachments'])
                                ->orderBy('created_at', 'asc')
                                ->paginate(50);

        // Mark messages as read
        $conversation->markAsReadForUser($user->id);

        // Get conversation participants
        $participants = User::whereIn('id', $conversation->participants)->get();

        return view('conversations.show', compact('conversation', 'messages', 'participants'));
    }

    /**
     * Send a new message in the conversation.
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to send messages in this conversation.');
        }

        $request->validate([
            'content' => 'required|string|max:10000',
            'reply_to_id' => 'nullable|exists:messages,id',
            'priority' => 'in:low,normal,high,urgent',
            'attachments.*' => 'file|max:10240', // 10MB max per file
        ]);

        // Validate and sanitize content
        $messageContent = $this->encryptionService->sanitizeContent($request->content);
        
        $messageData = [
            'content' => $messageContent,
            'recipients' => $conversation->participants,
        ];
        
        $validationErrors = $this->encryptionService->validateMessage($messageData);
        if (!empty($validationErrors)) {
            return back()->withErrors(['content' => implode(', ', $validationErrors)]);
        }

        // Create message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'reply_to_id' => $request->reply_to_id,
            'content' => $messageContent,
            'priority' => $request->input('priority', 'normal'),
            'is_encrypted' => $conversation->is_encrypted,
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                \App\Models\MessageAttachment::storeFile($file, $message, $conversation->is_encrypted);
            }
        }

        // Send notifications
        $this->notificationService->sendMessageNotifications($message);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->load(['sender', 'messageAttachments']),
            ]);
        }

        return back()->with('success', 'Message sent successfully!');
    }

    /**
     * Start a conversation with a specific user.
     */
    public function startWith(User $recipient)
    {
        $user = Auth::user();

        // Check if user can message this recipient
        if (!$this->canMessageUser($user, $recipient)) {
            abort(403, 'You do not have permission to message this user.');
        }

        // Check if direct conversation already exists
        $existingConversation = Conversation::createDirectConversation(
            $user->id,
            $recipient->id,
            $user->school_id
        );

        return redirect()->route('conversations.show', $existingConversation);
    }

    /**
     * Get available users that the current user can message.
     */
    protected function getAvailableUsers(User $user)
    {
        $query = User::where('school_id', $user->school_id)
                    ->where('id', '!=', $user->id);

        // Filter based on user role and permissions
        if ($user->hasRole('student')) {
            // Students can message teachers and other students in their class
            $query->where(function ($q) use ($user) {
                $q->whereHas('roles', function ($roleQuery) {
                    $roleQuery->whereIn('name', ['class_teacher', 'subject_teacher']);
                });
                
                if ($user->student) {
                    $q->orWhereHas('student', function ($studentQuery) use ($user) {
                        $studentQuery->where('class_id', $user->student->class_id);
                    });
                }
            });
        } elseif ($user->hasRole('parent')) {
            // Parents can message teachers of their children
            $childrenClassIds = $user->children ? $user->children->pluck('class_id')->toArray() : [];
            
            $query->whereHas('roles', function ($roleQuery) {
                $roleQuery->whereIn('name', ['class_teacher', 'subject_teacher']);
            });
        } elseif ($user->hasAnyRole(['class_teacher', 'subject_teacher'])) {
            // Teachers can message everyone except super admins
            $query->whereDoesntHave('roles', function ($roleQuery) {
                $roleQuery->where('name', 'super_admin');
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Check if user can message another user.
     */
    protected function canMessageUser(User $user, User $recipient): bool
    {
        // Super admin can message anyone
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Same school only
        if ($user->school_id !== $recipient->school_id) {
            return false;
        }

        // Check role-based messaging rules
        if ($user->hasRole('student')) {
            return $recipient->hasAnyRole(['class_teacher', 'subject_teacher']) ||
                   ($recipient->hasRole('student') && $user->student && $recipient->student && 
                    $user->student->class_id === $recipient->student->class_id);
        }

        if ($user->hasRole('parent')) {
            return $recipient->hasAnyRole(['class_teacher', 'subject_teacher']);
        }

        if ($user->hasAnyRole(['class_teacher', 'subject_teacher'])) {
            return !$recipient->hasRole('super_admin');
        }

        return false;
    }

    // ==================== ADMIN METHODS ====================

    /**
     * Display all conversations for super admin.
     */
    public function adminIndex(Request $request)
    {
        $user = Auth::user();
        $query = Conversation::with(['messages', 'creator'])
            ->where('school_id', $user->school_id);

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('status')) {
            switch ($request->status) {
                case 'active':
                    $query->where('is_archived', false);
                    break;
                case 'archived':
                    $query->where('is_archived', true);
                    break;
                case 'encrypted':
                    $query->where('is_encrypted', true);
                    break;
            }
        }

        $conversations = $query->orderBy('updated_at', 'desc')->paginate(20);

        // Get statistics
        $stats = [
            'total' => Conversation::where('school_id', $user->school_id)->count(),
            'active' => Conversation::where('school_id', $user->school_id)->where('is_archived', false)->count(),
            'archived' => Conversation::where('school_id', $user->school_id)->where('is_archived', true)->count(),
            'encrypted' => Conversation::where('school_id', $user->school_id)->where('is_encrypted', true)->count(),
        ];

        return view('admin.conversations.index', compact('conversations', 'stats'));
    }

    /**
     * Show conversation for admin with moderation tools.
     */
    public function adminShow(Conversation $conversation)
    {
        $user = Auth::user();

        // Super admin can view any conversation in their school
        if ($conversation->school_id !== $user->school_id) {
            abort(403, 'You do not have permission to view this conversation.');
        }

        // Load messages with pagination
        $messages = $conversation->messages()
                                ->with(['sender', 'replyTo.sender', 'messageAttachments'])
                                ->orderBy('created_at', 'asc')
                                ->paginate(50);

        // Get conversation participants
        $participants = User::whereIn('id', $conversation->participants)->get();

        return view('admin.conversations.show', compact('conversation', 'messages', 'participants'));
    }

    /**
     * Moderate conversation (archive, flag, etc.).
     */
    public function moderate(Request $request, Conversation $conversation)
    {
        $request->validate([
            'action' => 'required|in:archive,unarchive,flag,unflag,lock,unlock',
            'reason' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        // Check permissions
        if ($conversation->school_id !== $user->school_id) {
            abort(403, 'You do not have permission to moderate this conversation.');
        }

        switch ($request->action) {
            case 'archive':
                $conversation->update(['is_archived' => true, 'moderated_by' => $user->id, 'moderation_reason' => $request->reason]);
                $message = 'Conversation archived successfully.';
                break;
            case 'unarchive':
                $conversation->update(['is_archived' => false, 'moderated_by' => null, 'moderation_reason' => null]);
                $message = 'Conversation unarchived successfully.';
                break;
            case 'flag':
                $conversation->update(['is_flagged' => true, 'moderated_by' => $user->id, 'moderation_reason' => $request->reason]);
                $message = 'Conversation flagged successfully.';
                break;
            case 'unflag':
                $conversation->update(['is_flagged' => false, 'moderated_by' => null, 'moderation_reason' => null]);
                $message = 'Conversation unflagged successfully.';
                break;
            case 'lock':
                $conversation->update(['is_locked' => true, 'moderated_by' => $user->id, 'moderation_reason' => $request->reason]);
                $message = 'Conversation locked successfully.';
                break;
            case 'unlock':
                $conversation->update(['is_locked' => false, 'moderated_by' => null, 'moderation_reason' => null]);
                $message = 'Conversation unlocked successfully.';
                break;
        }

        return back()->with('success', $message);
    }

    // ==================== TEACHER METHODS ====================

    /**
     * Display conversations for teachers.
     */
    public function teacherIndex(Request $request)
    {
        $user = Auth::user();
        $query = Conversation::whereJsonContains('participants', $user->id)
            ->where('school_id', $user->school_id)
            ->with(['messages' => function ($q) {
                $q->latest()->limit(1);
            }]);

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('unread_only') && $request->unread_only) {
            $query->whereHas('messages', function ($q) use ($user) {
                $q->where('sender_id', '!=', $user->id)
                  ->where('is_read', false);
            });
        }

        $conversations = $query->orderBy('updated_at', 'desc')->paginate(15);

        return view('teacher.conversations.index', compact('conversations'));
    }

    // ==================== PARENT METHODS ====================

    /**
     * Display conversations for parents.
     */
    public function parentIndex(Request $request)
    {
        $user = Auth::user();
        $query = Conversation::whereJsonContains('participants', $user->id)
            ->where('school_id', $user->school_id)
            ->with(['messages' => function ($q) {
                $q->latest()->limit(1);
            }]);

        // Filter for parent-teacher conversations
        $query->where('type', 'parent_teacher');

        $conversations = $query->orderBy('updated_at', 'desc')->paginate(15);

        return view('parent.conversations.index', compact('conversations'));
    }

    /**
     * Create conversation form for parents.
     */
    public function parentCreate()
    {
        $user = Auth::user();
        
        // Get teachers for children's classes
        $teachers = collect();
        if ($user->children && $user->children->count() > 0) {
            $childrenClassIds = $user->children->pluck('class_id')->toArray();
            $teachers = User::where('school_id', $user->school_id)
                           ->whereHas('role', function ($q) {
                               $q->whereIn('slug', ['class_teacher', 'subject_teacher']);
                           })
                           ->get();
        }

        return view('parent.conversations.create', compact('teachers'));
    }

    /**
     * Store conversation for parents.
     */
    public function parentStore(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:10000',
            'child_id' => 'nullable|exists:students,id',
        ]);

        $user = Auth::user();
        $teacher = User::findOrFail($request->teacher_id);

        // Verify the teacher is in the same school
        if ($teacher->school_id !== $user->school_id) {
            abort(403, 'You cannot message teachers from other schools.');
        }

        // Check if direct conversation already exists
        $existingConversation = Conversation::createDirectConversation(
            $user->id,
            $teacher->id,
            $user->school_id,
            'parent_teacher'
        );

        // Create initial message
        $messageContent = $this->encryptionService->sanitizeContent($request->message);
        
        $message = Message::create([
            'conversation_id' => $existingConversation->id,
            'sender_id' => $user->id,
            'content' => $messageContent,
            'priority' => 'normal',
            'metadata' => $request->child_id ? ['child_id' => $request->child_id] : null,
        ]);

        // Send notifications
        $this->notificationService->sendMessageNotifications($message);

        return redirect()->route('parent.conversations.show', $existingConversation)
                        ->with('success', 'Message sent to teacher successfully!');
    }

    /**
     * Start conversation with teacher for parents.
     */
    public function startWithTeacher(User $teacher)
    {
        $user = Auth::user();

        // Check if user can message this teacher
        if (!$this->canMessageUser($user, $teacher)) {
            abort(403, 'You do not have permission to message this teacher.');
        }

        // Check if direct conversation already exists
        $conversationType = $user->hasRole('parent') ? 'parent_teacher' : 'direct';
        
        $existingConversation = Conversation::createDirectConversation(
            $user->id,
            $teacher->id,
            $user->school_id,
            $conversationType
        );

        return redirect()->route('conversations.show', $existingConversation);
    }

    // ==================== STUDENT METHODS ====================

    /**
     * Display conversations for students.
     */
    public function studentIndex(Request $request)
    {
        $user = Auth::user();
        $query = Conversation::whereJsonContains('participants', $user->id)
            ->where('school_id', $user->school_id)
            ->with(['messages' => function ($q) {
                $q->latest()->limit(1);
            }]);

        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('unread_only') && $request->unread_only) {
            $query->whereHas('messages', function ($q) use ($user) {
                $q->where('sender_id', '!=', $user->id)
                  ->where('is_read', false);
            });
        }

        $conversations = $query->orderBy('updated_at', 'desc')->paginate(15);

        return view('student.conversations.index', compact('conversations'));
    }

    /**
     * Archive conversation.
     */
    public function archive(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to archive this conversation.');
        }

        $conversation->update(['is_archived' => true]);

        return back()->with('success', 'Conversation archived successfully!');
    }

    /**
     * Unarchive conversation.
     */
    public function unarchive(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to unarchive this conversation.');
        }

        $conversation->update(['is_archived' => false]);

        return back()->with('success', 'Conversation unarchived successfully!');
    }

    /**
     * Mark conversation as read.
     */
    public function markAsRead(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to mark this conversation as read.');
        }

        $conversation->markAsReadForUser($user->id);

        return response()->json(['success' => true]);
    }

    // ==================== SHARED METHODS ====================

    /**
     * Get conversation participants.
     */
    public function getParticipants(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is a participant or admin
        if (!$conversation->hasParticipant($user->id) && !$user->hasRole('super_admin')) {
            abort(403, 'You do not have permission to view conversation participants.');
        }

        $participants = User::whereIn('id', $conversation->participants)
                           ->select('id', 'name', 'email')
                           ->get();

        return response()->json($participants);
    }

    /**
     * Search users for messaging.
     */
    public function searchUsers(Request $request)
    {
        $user = Auth::user();
        $query = $request->get('q');

        $availableUsers = $this->getAvailableUsers($user);

        if ($query) {
            $availableUsers = $availableUsers->filter(function ($availableUser) use ($query) {
                return stripos($availableUser->name, $query) !== false || 
                       stripos($availableUser->email, $query) !== false;
            });
        }

        return response()->json([
            'users' => $availableUsers->take(10)->map(function ($availableUser) {
                return [
                    'id' => $availableUser->id,
                    'name' => $availableUser->name,
                    'email' => $availableUser->email,
                    'role' => $availableUser->role->name ?? 'N/A',
                ];
            })
        ]);
    }
}
