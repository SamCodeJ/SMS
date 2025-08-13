<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Models\CalendarNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AcademicEventController extends Controller
{
    /**
     * Display a listing of academic events.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        $query = AcademicEvent::with(['academicTerm', 'creator', 'updater'])
            ->visibleToUser($user)
            ->active();
            
        // Apply filters
        if ($request->filled('event_type')) {
            $query->byType($request->event_type);
        }
        
        if ($request->filled('priority')) {
            $query->byPriority($request->priority);
        }
        
        if ($request->filled('academic_term_id')) {
            $query->byTerm($request->academic_term_id);
        }
        
        if ($request->filled('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->where('end_date', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }
        
        $events = $query->orderBy('start_date', 'desc')
                       ->orderBy('start_time', 'desc')
                       ->paginate(20);
        
        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $classes = SchoolClass::orderBy('name')->get();
        
        $eventTypes = [
            'holiday' => 'Holiday',
            'academic_activity' => 'Academic Activity', 
            'examination' => 'Examination',
            'sports' => 'Sports',
            'cultural' => 'Cultural',
            'meeting' => 'Meeting',
            'deadline' => 'Deadline',
            'workshop' => 'Workshop',
            'ceremony' => 'Ceremony',
            'other' => 'Other'
        ];
        
        $priorities = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'urgent' => 'Urgent'
        ];
        
        return view('academic-events.index', compact(
            'events',
            'academicTerms',
            'classes',
            'eventTypes',
            'priorities'
        ));
    }

    /**
     * Show the form for creating a new academic event.
     */
    public function create(): View
    {
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $classes = SchoolClass::orderBy('name')->get();
        
        $eventTypes = [
            'holiday' => 'Holiday',
            'academic_activity' => 'Academic Activity', 
            'examination' => 'Examination',
            'sports' => 'Sports',
            'cultural' => 'Cultural',
            'meeting' => 'Meeting',
            'deadline' => 'Deadline',
            'workshop' => 'Workshop',
            'ceremony' => 'Ceremony',
            'other' => 'Other'
        ];
        
        $priorities = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'urgent' => 'Urgent'
        ];
        
        $targetRoles = [
            'student' => 'Students',
            'teacher' => 'Teachers',
            'parent' => 'Parents',
            'admin' => 'Administrators'
        ];
        
        $recurrenceTypes = [
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly'
        ];
        
        return view('academic-events.create', compact(
            'academicTerms',
            'classes',
            'eventTypes',
            'priorities',
            'targetRoles',
            'recurrenceTypes'
        ));
    }

    /**
     * Store a newly created academic event.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_type' => 'required|in:holiday,academic_activity,examination,sports,cultural,meeting,deadline,workshop,ceremony,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'is_all_day' => 'boolean',
            'location' => 'nullable|string|max:255',
            'color_code' => 'nullable|string|size:7',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'target_roles' => 'nullable|array',
            'target_roles.*' => 'in:student,teacher,parent,admin',
            'target_classes' => 'nullable|array',
            'target_classes.*' => 'exists:classes,id',
            'is_recurring' => 'boolean',
            'recurrence_type' => 'nullable|required_if:is_recurring,true|in:daily,weekly,monthly,yearly',
            'recurrence_interval' => 'nullable|integer|min:1|max:365',
            'recurrence_end_date' => 'nullable|date|after:start_date',
            'recurrence_days' => 'nullable|array',
            'recurrence_days.*' => 'integer|between:1,7',
            'send_notifications' => 'boolean',
            'notification_days_before' => 'nullable|integer|min:0|max:365',
            'notes' => 'nullable|string',
        ]);

        // Set defaults
        $validated['school_id'] = Auth::user()->school_id ?? 1;
        $validated['created_by'] = Auth::id();
        $validated['color_code'] = $validated['color_code'] ?? $this->getDefaultColor($validated['event_type']);
        $validated['is_all_day'] = $request->boolean('is_all_day');
        $validated['is_recurring'] = $request->boolean('is_recurring');
        $validated['send_notifications'] = $request->boolean('send_notifications');
        
        // Handle time fields for all-day events
        if ($validated['is_all_day']) {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
        }

        DB::beginTransaction();
        try {
            $event = AcademicEvent::create($validated);
            
            // Schedule notifications if enabled
            if ($validated['send_notifications']) {
                $this->scheduleNotifications($event);
            }
            
            DB::commit();
            
            return redirect()->route('academic-events.show', $event)
                           ->with('success', 'Academic event created successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to create academic event: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified academic event.
     */
    public function show(AcademicEvent $academicEvent): View
    {
        $academicEvent->load(['academicTerm', 'creator', 'updater']);
        
        // Check if user can view this event
        if (!$academicEvent->isVisibleToUser(Auth::user())) {
            abort(403, 'You do not have permission to view this event.');
        }
        
        // Get related classes and notifications
        $relatedClasses = $academicEvent->classes();
        $notifications = $academicEvent->notifications()
            ->orderBy('scheduled_at')
            ->get();
            
        // Get recurring instances if applicable
        $recurringInstances = [];
        if ($academicEvent->is_recurring) {
            $recurringInstances = $academicEvent->generateRecurringInstances(
                now()->addMonths(6)
            );
        }
        
        return view('academic-events.show', compact(
            'academicEvent',
            'relatedClasses',
            'notifications',
            'recurringInstances'
        ));
    }

    /**
     * Show the form for editing the specified academic event.
     */
    public function edit(AcademicEvent $academicEvent): View
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $academicEvent->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this event.');
        }
        
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $classes = SchoolClass::orderBy('name')->get();
        
        $eventTypes = [
            'holiday' => 'Holiday',
            'academic_activity' => 'Academic Activity', 
            'examination' => 'Examination',
            'sports' => 'Sports',
            'cultural' => 'Cultural',
            'meeting' => 'Meeting',
            'deadline' => 'Deadline',
            'workshop' => 'Workshop',
            'ceremony' => 'Ceremony',
            'other' => 'Other'
        ];
        
        $priorities = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'urgent' => 'Urgent'
        ];
        
        $targetRoles = [
            'student' => 'Students',
            'teacher' => 'Teachers',
            'parent' => 'Parents',
            'admin' => 'Administrators'
        ];
        
        $recurrenceTypes = [
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly'
        ];
        
        return view('academic-events.edit', compact(
            'academicEvent',
            'academicTerms',
            'classes',
            'eventTypes',
            'priorities',
            'targetRoles',
            'recurrenceTypes'
        ));
    }

    /**
     * Update the specified academic event.
     */
    public function update(Request $request, AcademicEvent $academicEvent): RedirectResponse
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $academicEvent->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this event.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_type' => 'required|in:holiday,academic_activity,examination,sports,cultural,meeting,deadline,workshop,ceremony,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'is_all_day' => 'boolean',
            'location' => 'nullable|string|max:255',
            'color_code' => 'nullable|string|size:7',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'target_roles' => 'nullable|array',
            'target_roles.*' => 'in:student,teacher,parent,admin',
            'target_classes' => 'nullable|array',
            'target_classes.*' => 'exists:classes,id',
            'is_recurring' => 'boolean',
            'recurrence_type' => 'nullable|required_if:is_recurring,true|in:daily,weekly,monthly,yearly',
            'recurrence_interval' => 'nullable|integer|min:1|max:365',
            'recurrence_end_date' => 'nullable|date|after:start_date',
            'recurrence_days' => 'nullable|array',
            'recurrence_days.*' => 'integer|between:1,7',
            'send_notifications' => 'boolean',
            'notification_days_before' => 'nullable|integer|min:0|max:365',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $validated['is_all_day'] = $request->boolean('is_all_day');
        $validated['is_recurring'] = $request->boolean('is_recurring');
        $validated['send_notifications'] = $request->boolean('send_notifications');
        
        // Handle time fields for all-day events
        if ($validated['is_all_day']) {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
        }

        DB::beginTransaction();
        try {
            $academicEvent->update($validated);
            
            // Update notifications if settings changed
            if ($validated['send_notifications']) {
                // Cancel existing notifications
                $academicEvent->notifications()
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);
                    
                // Schedule new notifications
                $this->scheduleNotifications($academicEvent);
            }
            
            DB::commit();
            
            return redirect()->route('academic-events.show', $academicEvent)
                           ->with('success', 'Academic event updated successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to update academic event: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified academic event.
     */
    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $academicEvent->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to delete this event.');
        }
        
        DB::beginTransaction();
        try {
            // Cancel pending notifications
            $academicEvent->notifications()
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);
                
            $academicEvent->delete();
            
            DB::commit();
            
            return redirect()->route('academic-events.index')
                           ->with('success', 'Academic event deleted successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to delete academic event: ' . $e->getMessage());
        }
    }

    /**
     * Publish or unpublish an academic event.
     */
    public function togglePublish(AcademicEvent $academicEvent): JsonResponse
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $academicEvent->created_by !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $academicEvent->update([
            'is_published' => !$academicEvent->is_published,
            'published_at' => $academicEvent->is_published ? null : now(),
            'updated_by' => Auth::id(),
        ]);
        
        $status = $academicEvent->is_published ? 'published' : 'unpublished';
        
        return response()->json([
            'success' => true,
            'message' => "Event {$status} successfully",
            'is_published' => $academicEvent->is_published
        ]);
    }

    /**
     * Bulk operations on academic events.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|in:publish,unpublish,delete,activate,deactivate',
            'event_ids' => 'required|array|min:1',
            'event_ids.*' => 'exists:academic_events,id'
        ]);
        
        $eventIds = $request->event_ids;
        $action = $request->action;
        
        // Check permissions for each event
        $events = AcademicEvent::whereIn('id', $eventIds)->get();
        $unauthorizedCount = 0;
        
        foreach ($events as $event) {
            if (Auth::user()->role->slug !== 'super_admin' && $event->created_by !== Auth::id()) {
                $unauthorizedCount++;
                continue;
            }
            
            switch ($action) {
                case 'publish':
                    $event->update([
                        'is_published' => true,
                        'published_at' => now(),
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'unpublish':
                    $event->update([
                        'is_published' => false,
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'activate':
                    $event->update([
                        'is_active' => true,
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'deactivate':
                    $event->update([
                        'is_active' => false,
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'delete':
                    // Cancel notifications first
                    $event->notifications()
                        ->where('status', 'pending')
                        ->update(['status' => 'cancelled']);
                    $event->delete();
                    break;
            }
        }
        
        $processedCount = count($events) - $unauthorizedCount;
        $message = "{$processedCount} events processed successfully.";
        
        if ($unauthorizedCount > 0) {
            $message .= " {$unauthorizedCount} events skipped due to insufficient permissions.";
        }
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'processed' => $processedCount,
            'unauthorized' => $unauthorizedCount
        ]);
    }

    /**
     * Get default color for event type.
     */
    private function getDefaultColor(string $eventType): string
    {
        $colors = [
            'holiday' => '#e74c3c',        // Red
            'academic_activity' => '#3498db', // Blue
            'examination' => '#f39c12',    // Orange
            'sports' => '#27ae60',         // Green
            'cultural' => '#9b59b6',       // Purple
            'meeting' => '#34495e',        // Dark gray
            'deadline' => '#e67e22',       // Dark orange
            'workshop' => '#1abc9c',       // Teal
            'ceremony' => '#f1c40f',       // Yellow
            'other' => '#95a5a6'           // Light gray
        ];
        
        return $colors[$eventType] ?? '#3498db';
    }

    /**
     * Schedule notifications for an event.
     */
    private function scheduleNotifications(AcademicEvent $event): void
    {
        if (!$event->send_notifications) {
            return;
        }
        
        $notificationDate = $event->start_date->copy()->subDays($event->notification_days_before);
        
        // Don't schedule notifications for past dates
        if ($notificationDate->isPast()) {
            return;
        }
        
        // Get target users based on roles and classes
        $targetUsers = collect();
        
        // Add users by roles
        if (!empty($event->target_roles)) {
            foreach ($event->target_roles as $role) {
                $users = \App\Models\User::whereHas('role', function($q) use ($role) {
                    $q->where('slug', $role);
                })->get();
                $targetUsers = $targetUsers->merge($users);
            }
        }
        
        // Add users by classes (students, teachers, parents)
        if (!empty($event->target_classes)) {
            foreach ($event->target_classes as $classId) {
                // Students in the class
                $students = \App\Models\Student::where('class_id', $classId)
                    ->with('user')
                    ->get()
                    ->pluck('user');
                $targetUsers = $targetUsers->merge($students);
                
                // Teachers for the class
                $teachers = \App\Models\Teacher::whereHas('classes', function($q) use ($classId) {
                    $q->where('classes.id', $classId);
                })->with('user')->get()->pluck('user');
                $targetUsers = $targetUsers->merge($teachers);
                
                // Parents of students in the class
                $parents = \App\Models\StudentParent::whereHas('children', function($q) use ($classId) {
                    $q->where('class_id', $classId);
                })->with('user')->get()->pluck('user');
                $targetUsers = $targetUsers->merge($parents);
            }
        }
        
        // Remove duplicates
        $targetUsers = $targetUsers->unique('id');
        
        // Create notifications for each user
        foreach ($targetUsers as $user) {
            CalendarNotification::create([
                'school_id' => $event->school_id,
                'notifiable_type' => 'academic_event',
                'notifiable_id' => $event->id,
                'user_id' => $user->id,
                'title' => "Upcoming: {$event->title}",
                'message' => $this->generateNotificationMessage($event),
                'notification_type' => $this->getNotificationType($event->event_type),
                'delivery_method' => 'in_app',
                'scheduled_at' => $notificationDate,
                'priority' => $event->priority,
            ]);
        }
    }

    /**
     * Generate notification message for event.
     */
    private function generateNotificationMessage(AcademicEvent $event): string
    {
        $dateText = $event->date_range;
        $timeText = $event->time_range ? ' at ' . $event->time_range : '';
        $locationText = $event->location ? ' in ' . $event->location : '';
        
        return "Don't forget: {$event->title} is scheduled for {$dateText}{$timeText}{$locationText}.";
    }

    /**
     * Get notification type based on event type.
     */
    private function getNotificationType(string $eventType): string
    {
        $mapping = [
            'holiday' => 'holiday_reminder',
            'examination' => 'exam_reminder',
            'deadline' => 'deadline_approaching',
            'meeting' => 'reminder',
            'academic_activity' => 'reminder',
            'sports' => 'reminder',
            'cultural' => 'reminder',
            'workshop' => 'reminder',
            'ceremony' => 'reminder',
            'other' => 'reminder'
        ];
        
        return $mapping[$eventType] ?? 'reminder';
    }
}
