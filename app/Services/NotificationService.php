<?php

namespace App\Services;

use App\Models\User;
use App\Models\Message;
use App\Models\Communication;
use App\Models\NotificationSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NotificationService
{
    protected $smsApiUrl;
    protected $smsApiKey;
    protected $emailFrom;

    public function __construct()
    {
        $this->smsApiUrl = config('services.sms.api_url');
        $this->smsApiKey = config('services.sms.api_key');
        $this->emailFrom = config('mail.from.address');
    }

    /**
     * Send notifications for a new message.
     */
    public function sendMessageNotifications(Message $message): void
    {
        $conversation = $message->conversation;
        $sender = $message->sender;
        
        // Get all participants except the sender
        $participantIds = array_filter($conversation->participants, fn($id) => $id !== $message->sender_id);
        
        foreach ($participantIds as $participantId) {
            $participant = User::find($participantId);
            if (!$participant) continue;

            $settings = NotificationSetting::getForUser($participantId);
            
            // Check if sender is blocked
            if ($settings->isUserBlocked($message->sender_id)) {
                continue;
            }

            // Send email notification
            if ($settings->shouldReceiveEmailNotification('message', $message->priority)) {
                $this->sendEmailNotification($participant, $message);
            }

            // Send SMS notification
            if ($settings->shouldReceiveSmsNotification('message', $message->priority)) {
                $this->sendSmsNotification($participant, $message);
            }

            // Send push notification
            if ($settings->shouldReceivePushNotification($message->priority)) {
                $this->sendPushNotification($participant, $message);
            }
        }

        // Mark notification as sent
        $message->update(['notification_sent' => true]);
    }

    /**
     * Send notifications for a communication/announcement.
     */
    public function sendCommunicationNotifications(Communication $communication): void
    {
        $targetUsers = $this->getTargetUsers($communication);

        foreach ($targetUsers as $user) {
            $settings = NotificationSetting::getForUser($user->id);

            // Send email notification
            if ($communication->send_email && $settings->shouldReceiveEmailNotification('announcement', $communication->priority)) {
                $this->sendCommunicationEmailNotification($user, $communication);
            }

            // Send SMS notification
            if ($communication->send_sms && $settings->shouldReceiveSmsNotification('announcement', $communication->priority)) {
                $this->sendCommunicationSmsNotification($user, $communication);
            }

            // Send push notification
            if ($settings->shouldReceivePushNotification($communication->priority)) {
                $this->sendCommunicationPushNotification($user, $communication);
            }
        }

        // Update delivery status
        $deliveryStatus = $communication->delivery_status ?? [];
        $deliveryStatus['notifications_sent_at'] = now()->toISOString();
        $deliveryStatus['total_recipients'] = $targetUsers->count();
        $communication->update(['delivery_status' => $deliveryStatus]);
    }

    /**
     * Send email notification for a message.
     */
    protected function sendEmailNotification(User $recipient, Message $message): void
    {
        try {
            $sender = $message->sender;
            $conversation = $message->conversation;
            
            $subject = "New Message from {$sender->name}";
            if ($conversation->title) {
                $subject .= " - {$conversation->title}";
            }

            $emailData = [
                'recipient' => $recipient,
                'sender' => $sender,
                'message' => $message,
                'conversation' => $conversation,
                'subject' => $subject,
                'content' => $message->excerpt,
                'view_url' => route('conversations.show', $conversation->id),
            ];

            Mail::send('emails.new-message', $emailData, function ($mail) use ($recipient, $subject) {
                $mail->to($recipient->email, $recipient->name)
                     ->subject($subject);
            });

            Log::info("Email notification sent to {$recipient->email} for message {$message->id}");
        } catch (\Exception $e) {
            Log::error("Failed to send email notification: " . $e->getMessage());
        }
    }

    /**
     * Send SMS notification for a message.
     */
    protected function sendSmsNotification(User $recipient, Message $message): void
    {
        if (!$recipient->phone || !$this->smsApiKey) {
            return;
        }

        try {
            $sender = $message->sender;
            $text = "New message from {$sender->name}: {$message->excerpt}";
            
            if (strlen($text) > 160) {
                $text = substr($text, 0, 157) . '...';
            }

            $response = Http::post($this->smsApiUrl, [
                'api_key' => $this->smsApiKey,
                'to' => $recipient->phone,
                'message' => $text,
            ]);

            if ($response->successful()) {
                Log::info("SMS notification sent to {$recipient->phone} for message {$message->id}");
            } else {
                Log::error("Failed to send SMS notification: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Failed to send SMS notification: " . $e->getMessage());
        }
    }

    /**
     * Send push notification for a message.
     */
    protected function sendPushNotification(User $recipient, Message $message): void
    {
        // Implementation would depend on your push notification service (FCM, Pusher, etc.)
        try {
            $sender = $message->sender;
            $title = "New Message from {$sender->name}";
            $body = $message->excerpt;

            // Example using a generic push service
            // You would replace this with your actual push notification implementation
            Log::info("Push notification would be sent to user {$recipient->id} for message {$message->id}");
            
            // Example Firebase Cloud Messaging implementation:
            /*
            $fcmToken = $recipient->fcm_token;
            if ($fcmToken) {
                Http::post('https://fcm.googleapis.com/fcm/send', [
                    'to' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                        'click_action' => route('conversations.show', $message->conversation_id),
                    ],
                ], [
                    'Authorization' => 'key=' . config('services.fcm.server_key'),
                    'Content-Type' => 'application/json',
                ]);
            }
            */
        } catch (\Exception $e) {
            Log::error("Failed to send push notification: " . $e->getMessage());
        }
    }

    /**
     * Send email notification for a communication.
     */
    protected function sendCommunicationEmailNotification(User $recipient, Communication $communication): void
    {
        try {
            $sender = $communication->sender;
            
            $subject = "School Announcement: {$communication->title}";

            $emailData = [
                'recipient' => $recipient,
                'sender' => $sender,
                'communication' => $communication,
                'subject' => $subject,
                'content' => $communication->content,
            ];

            Mail::send('emails.communication-notification', $emailData, function ($mail) use ($recipient, $subject) {
                $mail->to($recipient->email, $recipient->name)
                     ->subject($subject);
            });

            Log::info("Communication email notification sent to {$recipient->email} for communication {$communication->id}");
        } catch (\Exception $e) {
            Log::error("Failed to send communication email notification: " . $e->getMessage());
        }
    }

    /**
     * Send SMS notification for a communication.
     */
    protected function sendCommunicationSmsNotification(User $recipient, Communication $communication): void
    {
        if (!$recipient->phone || !$this->smsApiKey) {
            return;
        }

        try {
            $sender = $communication->sender;
            $text = "School Announcement from {$sender->name}: {$communication->title}";
            
            if (strlen($text) > 160) {
                $text = substr($text, 0, 157) . '...';
            }

            // SMS API implementation would go here
            // For now, just log it
            Log::info("SMS notification would be sent to {$recipient->phone}: {$text}");
        } catch (\Exception $e) {
            Log::error("Failed to send communication SMS notification: " . $e->getMessage());
        }
    }

    /**
     * Send push notification for a communication.
     */
    protected function sendCommunicationPushNotification(User $recipient, Communication $communication): void
    {
        try {
            $data = [
                'title' => 'School Announcement',
                'body' => $communication->title,
                'type' => 'communication',
                'communication_id' => $communication->id,
                'sender_name' => $communication->sender->name,
                'priority' => $communication->priority,
                'url' => route('dashboard'), // Generic fallback for push notifications
            ];

            // Push notification implementation would go here
            // For now, just log it
            Log::info("Push notification would be sent to user {$recipient->id}: " . json_encode($data));
        } catch (\Exception $e) {
            Log::error("Failed to send communication push notification: " . $e->getMessage());
        }
    }

    /**
     * Get target users for a communication.
     */
    protected function getTargetUsers(Communication $communication)
    {
        $query = User::where('school_id', $communication->school_id);

        // Filter by specific users
        if ($communication->target_users) {
            return $query->whereIn('id', $communication->target_users)->get();
        }

        // Filter by target audience
        switch ($communication->target_audience) {
            case 'all_students':
                return $query->whereHas('roles', function ($q) {
                    $q->where('name', 'student');
                })->get();
                
            case 'all_teachers':
                return $query->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['subject_teacher', 'class_teacher']);
                })->get();
                
            case 'all_parents':
                return $query->whereHas('roles', function ($q) {
                    $q->where('name', 'parent');
                })->get();
                
            case 'specific_class':
                if ($communication->target_classes) {
                    return $query->whereHas('student', function ($q) use ($communication) {
                        $q->whereIn('class_id', $communication->target_classes);
                    })->orWhereHas('roles', function ($q) {
                        $q->where('name', 'parent');
                    })->whereHas('children', function ($q) use ($communication) {
                        $q->whereIn('class_id', $communication->target_classes);
                    })->get();
                }
                break;
                
            default:
                return $query->get();
        }

        return collect();
    }
}
