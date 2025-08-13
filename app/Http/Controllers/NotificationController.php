<?php

namespace App\Http\Controllers;

use App\Services\EnhancedNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(EnhancedNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display the notification dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->get('per_page', 20);
        $filter = $request->get('filter', 'all'); // all, unread, read
        $type = $request->get('type', 'all');
        $priority = $request->get('priority', 'all');

        $query = $user->notifications()->orderBy('created_at', 'desc');

        // Apply filters
        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'read') {
            $query->whereNotNull('read_at');
        }

        if ($type !== 'all') {
            $query->where('type', 'like', '%' . $type . '%');
        }

        if ($priority !== 'all') {
            $query->whereJsonContains('data->priority', $priority);
        }

        $notifications = $query->paginate($perPage);
        
        // Get notification statistics
        $stats = $this->notificationService->getNotificationStats($user);
        
        // Get recent notification types for filter dropdown
        $notificationTypes = $user->notifications()
            ->select('type')
            ->distinct()
            ->pluck('type')
            ->map(function ($type) {
                return [
                    'value' => class_basename($type),
                    'label' => ucwords(str_replace(['Notification', 'App\\Notifications\\'], '', $type))
                ];
            });

        if ($request->ajax()) {
            return response()->json([
                'notifications' => $notifications,
                'stats' => $stats
            ]);
        }

        return view('notifications.index', compact('notifications', 'stats', 'notificationTypes'));
    }

    /**
     * Get unread notifications count.
     */
    public function getUnreadCount()
    {
        $count = Auth::user()->unreadNotifications()->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications for real-time updates.
     */
    public function getRecent()
    {
        $user = Auth::user();
        $notifications = $user->unreadNotifications()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'message' => $notification->data['message'] ?? '',
                    'icon' => $notification->data['icon'] ?? 'bell',
                    'priority' => $notification->data['priority'] ?? 'medium',
                    'created_at' => $notification->created_at->diffForHumans(),
                    'action_url' => $notification->data['action_url'] ?? null,
                ];
            });

        return response()->json($notifications);
    }

    /**
     * Mark notifications as read.
     */
    public function markAsRead(Request $request)
    {
        $user = Auth::user();
        $notificationIds = $request->input('notification_ids', []);

        $this->notificationService->markAsRead($user, $notificationIds);

        $message = empty($notificationIds) 
            ? 'All notifications marked as read' 
            : 'Selected notifications marked as read';

        return response()->json([
            'success' => true,
            'message' => $message,
            'unread_count' => $user->unreadNotifications()->count()
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markSingleAsRead($notificationId)
    {
        $user = Auth::user();
        $notification = $user->notifications()->find($notificationId);

        if (!$notification) {
            return response()->json(['error' => 'Notification not found'], 404);
        }

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'unread_count' => $user->unreadNotifications()->count()
        ]);
    }

    /**
     * Delete notifications.
     */
    public function delete(Request $request)
    {
        $user = Auth::user();
        $notificationIds = $request->input('notification_ids', []);

        $query = $user->notifications();
        
        if (!empty($notificationIds)) {
            $query->whereIn('id', $notificationIds);
        }

        $deletedCount = $query->delete();

        $message = empty($notificationIds) 
            ? "All notifications deleted" 
            : "{$deletedCount} notifications deleted";

        return response()->json([
            'success' => true,
            'message' => $message,
            'deleted_count' => $deletedCount
        ]);
    }

    /**
     * Show notification details.
     */
    public function show($notificationId)
    {
        $user = Auth::user();
        $notification = $user->notifications()->find($notificationId);

        if (!$notification) {
            abort(404, 'Notification not found');
        }

        // Mark as read if not already read
        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        // Redirect to action URL if available
        if (!empty($notification->data['action_url'])) {
            return redirect($notification->data['action_url']);
        }

        return view('notifications.show', compact('notification'));
    }

    /**
     * Get notification analytics.
     */
    public function analytics()
    {
        $user = Auth::user();
        
        // Notification stats by time period
        $dailyStats = $user->notifications()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Notification stats by type
        $typeStats = $user->notifications()
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => class_basename($item->type),
                    'count' => $item->count
                ];
            });

        // Notification stats by priority
        $priorityStats = $user->notifications()
            ->select(DB::raw('JSON_EXTRACT(data, "$.priority") as priority'), DB::raw('COUNT(*) as count'))
            ->whereNotNull(DB::raw('JSON_EXTRACT(data, "$.priority")'))
            ->groupBy('priority')
            ->get();

        // Read vs Unread ratio
        $readStats = [
            'read' => $user->readNotifications()->count(),
            'unread' => $user->unreadNotifications()->count()
        ];

        return response()->json([
            'daily_stats' => $dailyStats,
            'type_stats' => $typeStats,
            'priority_stats' => $priorityStats,
            'read_stats' => $readStats
        ]);
    }

    /**
     * Test notification sending.
     */
    public function test(Request $request)
    {
        $request->validate([
            'type' => 'required|in:message,grade,fee,event',
        ]);

        $user = Auth::user();
        $type = $request->input('type');

        try {
            switch ($type) {
                case 'message':
                    $user->notify(new \App\Notifications\MessageNotification(
                        new \App\Models\Message([
                            'message' => 'This is a test message notification.',
                            'sender_id' => $user->id
                        ]),
                        'new_message'
                    ));
                    break;

                case 'grade':
                    if ($user->student) {
                        $user->notify(new \App\Notifications\GradeNotification(
                            new \App\Models\Grade(['grade' => 'A+']),
                            $user->student,
                            new \App\Models\Subject(['name' => 'Test Subject']),
                            'new_grade'
                        ));
                    }
                    break;

                case 'fee':
                    if ($user->student) {
                        $user->notify(new \App\Notifications\FeePaymentNotification(
                            new \App\Models\FeePayment(['amount' => 1000, 'due_date' => now()->addDays(7)]),
                            $user->student,
                            'due'
                        ));
                    }
                    break;

                case 'event':
                    $user->notify(new \App\Notifications\AcademicEventNotification(
                        new \App\Models\AcademicEvent([
                            'title' => 'Test Academic Event',
                            'start_date' => now()->addDays(3)
                        ]),
                        'event_reminder'
                    ));
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => "Test {$type} notification sent successfully!"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export notification history.
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        $format = $request->input('format', 'json'); // json, csv

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => class_basename($notification->type),
                    'title' => $notification->data['title'] ?? '',
                    'message' => $notification->data['message'] ?? '',
                    'priority' => $notification->data['priority'] ?? 'medium',
                    'read_at' => $notification->read_at?->toISOString(),
                    'created_at' => $notification->created_at->toISOString(),
                ];
            });

        if ($format === 'csv') {
            $filename = 'notifications_' . now()->format('Y-m-d') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($notifications) {
                $file = fopen('php://output', 'w');
                
                // Add headers
                fputcsv($file, ['ID', 'Type', 'Title', 'Message', 'Priority', 'Read At', 'Created At']);
                
                // Add data
                foreach ($notifications as $notification) {
                    fputcsv($file, [
                        $notification['id'],
                        $notification['type'],
                        $notification['title'],
                        $notification['message'],
                        $notification['priority'],
                        $notification['read_at'],
                        $notification['created_at'],
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // JSON format
        return response()->json($notifications)
            ->header('Content-Disposition', 'attachment; filename="notifications_' . now()->format('Y-m-d') . '.json"');
    }

    /**
     * Update notification preferences (redirect to existing controller).
     */
    public function preferences()
    {
        return redirect()->route('notification-settings.show');
    }
} 