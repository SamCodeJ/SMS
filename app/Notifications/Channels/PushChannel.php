<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PushChannel
{
    protected $fcmServerKey;
    protected $fcmUrl;

    public function __construct()
    {
        $this->fcmServerKey = config('services.firebase.server_key');
        $this->fcmUrl = config('services.firebase.url', 'https://fcm.googleapis.com/fcm/send');
    }

    /**
     * Send the given notification.
     */
    public function send($notifiable, Notification $notification)
    {
        if (!$this->fcmServerKey) {
            Log::warning('Firebase FCM server key not configured');
            return;
        }

        $fcmToken = $notifiable->fcm_token ?? $notifiable->push_token;
        
        if (!$fcmToken) {
            Log::debug("No FCM token found for user {$notifiable->id}");
            return;
        }

        $pushData = $notification->toPush($notifiable);
        
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'key=' . $this->fcmServerKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($this->fcmUrl, [
                    'to' => $fcmToken,
                    'notification' => [
                        'title' => $pushData['title'],
                        'body' => $pushData['body'],
                        'icon' => $pushData['icon'] ?? 'default',
                        'click_action' => $pushData['url'] ?? url('/'),
                        'sound' => 'default',
                    ],
                    'data' => [
                        'priority' => $pushData['priority'] ?? 'medium',
                        'type' => get_class($notification),
                        'url' => $pushData['url'] ?? url('/'),
                    ],
                    'priority' => $this->mapPriority($pushData['priority'] ?? 'medium'),
                ]);

            if ($response->successful()) {
                Log::info("Push notification sent successfully to user {$notifiable->id}");
                $this->updateDeliveryStatus($notifiable, $notification, 'push', 'sent');
            } else {
                Log::error("Failed to send push notification: " . $response->body());
                $this->updateDeliveryStatus($notifiable, $notification, 'push', 'failed', $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Push notification exception: " . $e->getMessage());
            $this->updateDeliveryStatus($notifiable, $notification, 'push', 'failed', $e->getMessage());
        }
    }

    /**
     * Map application priority to FCM priority.
     */
    protected function mapPriority($priority)
    {
        return match($priority) {
            'urgent', 'high' => 'high',
            'medium', 'normal' => 'normal',
            'low' => 'normal',
            default => 'normal'
        };
    }

    /**
     * Update delivery status in the notification record.
     */
    protected function updateDeliveryStatus($notifiable, $notification, $channel, $status, $error = null)
    {
        if (method_exists($notification, 'updateDeliveryStatus')) {
            $notification->updateDeliveryStatus($channel, $status, $error);
        } else {
            // Fallback: update the notification record directly
            $notifiable->notifications()
                ->where('id', $notification->id)
                ->update([
                    'delivery_status' => array_merge(
                        $notifiable->notifications()->where('id', $notification->id)->value('delivery_status') ?? [],
                        [$channel => ['status' => $status, 'error' => $error, 'sent_at' => now()]]
                    )
                ]);
        }
    }
} 