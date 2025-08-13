<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\NotificationSetting;

abstract class BaseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $priority = 'medium';
    protected $metadata = [];
    protected $groupId = null;

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        $settings = NotificationSetting::getForUser($notifiable->id);
        $channels = ['database']; // Always store in database for history
        
        // Check if user should receive email
        if ($this->shouldSendEmail($notifiable, $settings)) {
            $channels[] = 'mail';
        }
        
        // Check if user should receive SMS
        if ($this->shouldSendSms($notifiable, $settings)) {
            $channels[] = 'sms';
        }
        
        // Check if user should receive push notification
        if ($this->shouldSendPush($notifiable, $settings)) {
            $channels[] = 'push';
        }
        
        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject($this->getSubject())
            ->line($this->getMessage())
            ->when($this->getActionUrl(), function ($mail) {
                return $mail->action($this->getActionText(), $this->getActionUrl());
            })
            ->line($this->getFooterMessage());
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'action_url' => $this->getActionUrl(),
            'action_text' => $this->getActionText(),
            'icon' => $this->getIcon(),
            'priority' => $this->priority,
            'metadata' => $this->metadata,
            'group_id' => $this->groupId,
        ];
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms($notifiable)
    {
        $message = $this->getSmsMessage();
        
        if (strlen($message) > 160) {
            $message = substr($message, 0, 157) . '...';
        }
        
        return $message;
    }

    /**
     * Get the push notification representation.
     */
    public function toPush($notifiable)
    {
        return [
            'title' => $this->getTitle(),
            'body' => $this->getMessage(),
            'icon' => $this->getIcon(),
            'url' => $this->getActionUrl(),
            'priority' => $this->priority,
        ];
    }

    /**
     * Check if email should be sent based on user settings.
     */
    protected function shouldSendEmail($notifiable, $settings)
    {
        return $settings->shouldReceiveEmailNotification($this->getNotificationType(), $this->priority);
    }

    /**
     * Check if SMS should be sent based on user settings.
     */
    protected function shouldSendSms($notifiable, $settings)
    {
        return $notifiable->phone && $settings->shouldReceiveSmsNotification($this->getNotificationType(), $this->priority);
    }

    /**
     * Check if push notification should be sent based on user settings.
     */
    protected function shouldSendPush($notifiable, $settings)
    {
        return $settings->shouldReceivePushNotification($this->priority);
    }

    /**
     * Set the priority of the notification.
     */
    public function setPriority($priority)
    {
        $this->priority = $priority;
        return $this;
    }

    /**
     * Set metadata for the notification.
     */
    public function setMetadata(array $metadata)
    {
        $this->metadata = $metadata;
        return $this;
    }

    /**
     * Set group ID for the notification.
     */
    public function setGroupId($groupId)
    {
        $this->groupId = $groupId;
        return $this;
    }

    // Abstract methods that must be implemented by child classes
    abstract protected function getTitle();
    abstract protected function getMessage();
    abstract protected function getSubject();
    abstract protected function getSmsMessage();
    abstract protected function getNotificationType();
    
    // Optional methods with default implementations
    protected function getActionUrl()
    {
        return null;
    }
    
    protected function getActionText()
    {
        return 'View Details';
    }
    
    protected function getIcon()
    {
        return 'bell';
    }
    
    protected function getFooterMessage()
    {
        return 'Thank you for using our SMS system!';
    }
} 