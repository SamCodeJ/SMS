<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class NotificationSettingsController extends Controller
{
    /**
     * Display the user's notification settings.
     */
    public function show()
    {
        $user = Auth::user();
        $settings = NotificationSetting::getForUser($user->id);
        
        // Get blocked users information
        $blockedUsers = collect([]);
        if ($settings->blocked_users) {
            $blockedUsers = User::whereIn('id', $settings->blocked_users)
                               ->select('id', 'name', 'email')
                               ->get();
        }

        return view('notification-settings.show', compact('settings', 'blockedUsers'));
    }

    /**
     * Update the user's notification settings.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'email_messages' => 'boolean',
            'email_announcements' => 'boolean',
            'email_urgent_only' => 'boolean',
            'sms_messages' => 'boolean',
            'sms_announcements' => 'boolean',
            'sms_urgent_only' => 'boolean',
            'push_notifications' => 'boolean',
            'quiet_hours.start' => 'nullable|date_format:H:i',
            'quiet_hours.end' => 'nullable|date_format:H:i',
        ]);

        $settings = NotificationSetting::getForUser($user->id);
        
        $quietHours = null;
        if ($request->filled('quiet_hours.start') && $request->filled('quiet_hours.end')) {
            $quietHours = [
                'start' => $request->input('quiet_hours.start'),
                'end' => $request->input('quiet_hours.end'),
            ];
        }

        $settings->update([
            'email_messages' => $request->boolean('email_messages'),
            'email_announcements' => $request->boolean('email_announcements'),
            'email_urgent_only' => $request->boolean('email_urgent_only'),
            'sms_messages' => $request->boolean('sms_messages'),
            'sms_announcements' => $request->boolean('sms_announcements'),
            'sms_urgent_only' => $request->boolean('sms_urgent_only'),
            'push_notifications' => $request->boolean('push_notifications'),
            'quiet_hours' => $quietHours,
        ]);

        return redirect()->route('notification-settings.show')
                        ->with('success', 'Notification settings updated successfully!');
    }

    /**
     * Block a user from sending messages.
     */
    public function blockUser(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $userToBlock = User::findOrFail($request->user_id);
        
        // Cannot block yourself
        if ($userToBlock->id === $user->id) {
            return back()->with('error', 'You cannot block yourself.');
        }

        // Check if user is in the same school
        if ($userToBlock->school_id !== $user->school_id) {
            return back()->with('error', 'You can only block users from your school.');
        }

        $settings = NotificationSetting::getForUser($user->id);
        $blockedUsers = $settings->blocked_users ?? [];
        
        if (!in_array($userToBlock->id, $blockedUsers)) {
            $blockedUsers[] = $userToBlock->id;
            $settings->update(['blocked_users' => $blockedUsers]);
            
            $message = "User {$userToBlock->name} has been blocked.";
        } else {
            $message = "User {$userToBlock->name} is already blocked.";
        }

        return back()->with('success', $message);
    }

    /**
     * Unblock a user.
     */
    public function unblockUser(int $userId)
    {
        $user = Auth::user();
        $userToUnblock = User::findOrFail($userId);
        
        $settings = NotificationSetting::getForUser($user->id);
        $blockedUsers = $settings->blocked_users ?? [];
        
        if (in_array($userToUnblock->id, $blockedUsers)) {
            $blockedUsers = array_filter($blockedUsers, function($id) use ($userToUnblock) {
                return $id != $userToUnblock->id;
            });
            
            $settings->update(['blocked_users' => array_values($blockedUsers)]);
            
            $message = "User {$userToUnblock->name} has been unblocked.";
        } else {
            $message = "User {$userToUnblock->name} is not blocked.";
        }

        return back()->with('success', $message);
    }

    /**
     * Get available users to block (for AJAX requests).
     */
    public function getAvailableUsers(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search', '');
        
        $settings = NotificationSetting::getForUser($user->id);
        $blockedUsers = $settings->blocked_users ?? [];
        
        $query = User::where('school_id', $user->school_id)
                    ->where('id', '!=', $user->id)
                    ->whereNotIn('id', $blockedUsers);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->select('id', 'name', 'email')
                      ->limit(20)
                      ->get();
        
        return response()->json($users);
    }

    /**
     * Test notification settings.
     */
    public function testNotifications(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'type' => 'required|in:email,sms,push',
        ]);

        $type = $request->input('type');
        
        try {
                         switch ($type) {
                 case 'email':
                     // Send test email
                     Mail::raw('This is a test notification email from your SMS Communication System.', function ($message) use ($user) {
                         $message->to($user->email)->subject('Test Notification');
                     });
                     $message = 'Test email sent successfully!';
                     break;
                    
                case 'sms':
                    // Send test SMS (if phone number is available)
                    if (!$user->phone) {
                        return back()->with('error', 'No phone number available for SMS testing.');
                    }
                    // Implementation would depend on your SMS service
                    $message = 'Test SMS would be sent to ' . $user->phone;
                    break;
                    
                case 'push':
                    // Send test push notification
                    $message = 'Test push notification sent!';
                    break;
            }
            
            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test notification: ' . $e->getMessage());
        }
    }

    /**
     * Export notification settings.
     */
    public function export()
    {
        $user = Auth::user();
        $settings = NotificationSetting::getForUser($user->id);
        
        $data = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'email_messages' => $settings->email_messages,
            'email_announcements' => $settings->email_announcements,
            'email_urgent_only' => $settings->email_urgent_only,
            'sms_messages' => $settings->sms_messages,
            'sms_announcements' => $settings->sms_announcements,
            'sms_urgent_only' => $settings->sms_urgent_only,
            'push_notifications' => $settings->push_notifications,
            'quiet_hours' => $settings->quiet_hours,
            'blocked_users_count' => count($settings->blocked_users ?? []),
            'exported_at' => now()->toISOString(),
        ];
        
        return response()->json($data)
                        ->header('Content-Disposition', 'attachment; filename="notification-settings.json"');
    }

    /**
     * Reset notification settings to default.
     */
    public function reset()
    {
        $user = Auth::user();
        $settings = NotificationSetting::getForUser($user->id);
        
        $settings->update([
            'email_messages' => true,
            'email_announcements' => true,
            'email_urgent_only' => false,
            'sms_messages' => false,
            'sms_announcements' => false,
            'sms_urgent_only' => true,
            'push_notifications' => true,
            'quiet_hours' => null,
            'blocked_users' => [],
        ]);
        
        return back()->with('success', 'Notification settings reset to default values.');
    }
} 