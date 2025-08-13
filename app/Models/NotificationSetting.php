<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    protected $fillable = [
        'user_id',
        'email_messages',
        'email_announcements',
        'email_urgent_only',
        'sms_messages',
        'sms_announcements',
        'sms_urgent_only',
        'push_notifications',
        'quiet_hours',
        'blocked_users',
    ];

    protected $casts = [
        'email_messages' => 'boolean',
        'email_announcements' => 'boolean',
        'email_urgent_only' => 'boolean',
        'sms_messages' => 'boolean',
        'sms_announcements' => 'boolean',
        'sms_urgent_only' => 'boolean',
        'push_notifications' => 'boolean',
        'quiet_hours' => 'array',
        'blocked_users' => 'array',
    ];

    /**
     * Get the user that owns the notification settings.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user should receive email notification for a message.
     */
    public function shouldReceiveEmailNotification(string $messageType, string $priority = 'normal'): bool
    {
        if ($this->isInQuietHours()) {
            return $priority === 'urgent';
        }

        if ($this->email_urgent_only) {
            return $priority === 'urgent';
        }

        return match($messageType) {
            'message', 'direct' => $this->email_messages,
            'announcement' => $this->email_announcements,
            default => true,
        };
    }

    /**
     * Check if user should receive SMS notification for a message.
     */
    public function shouldReceiveSmsNotification(string $messageType, string $priority = 'normal'): bool
    {
        if ($this->isInQuietHours()) {
            return $priority === 'urgent';
        }

        if ($this->sms_urgent_only) {
            return $priority === 'urgent';
        }

        return match($messageType) {
            'message', 'direct' => $this->sms_messages,
            'announcement' => $this->sms_announcements,
            default => false,
        };
    }

    /**
     * Check if user should receive push notification.
     */
    public function shouldReceivePushNotification(string $priority = 'normal'): bool
    {
        if (!$this->push_notifications) {
            return false;
        }

        if ($this->isInQuietHours()) {
            return $priority === 'urgent';
        }

        return true;
    }

    /**
     * Check if current time is within quiet hours.
     */
    public function isInQuietHours(): bool
    {
        if (!$this->quiet_hours || !isset($this->quiet_hours['start']) || !isset($this->quiet_hours['end'])) {
            return false;
        }

        $now = now()->format('H:i');
        $start = $this->quiet_hours['start'];
        $end = $this->quiet_hours['end'];

        // Handle quiet hours that span midnight
        if ($start > $end) {
            return $now >= $start || $now <= $end;
        }

        return $now >= $start && $now <= $end;
    }

    /**
     * Check if a user is blocked.
     */
    public function isUserBlocked(int $userId): bool
    {
        return in_array($userId, $this->blocked_users ?? []);
    }

    /**
     * Block a user.
     */
    public function blockUser(int $userId): void
    {
        $blocked = $this->blocked_users ?? [];
        if (!in_array($userId, $blocked)) {
            $blocked[] = $userId;
            $this->update(['blocked_users' => $blocked]);
        }
    }

    /**
     * Unblock a user.
     */
    public function unblockUser(int $userId): void
    {
        $blocked = $this->blocked_users ?? [];
        $blocked = array_values(array_filter($blocked, fn($id) => $id !== $userId));
        $this->update(['blocked_users' => $blocked]);
    }

    /**
     * Get or create notification settings for a user.
     */
    public static function getForUser(int $userId): self
    {
        return self::firstOrCreate(
            ['user_id' => $userId],
            [
                'email_messages' => true,
                'email_announcements' => true,
                'email_urgent_only' => false,
                'sms_messages' => false,
                'sms_announcements' => true,
                'sms_urgent_only' => true,
                'push_notifications' => true,
            ]
        );
    }

    /**
     * Set default quiet hours (10 PM to 7 AM).
     */
    public function setDefaultQuietHours(): void
    {
        $this->update([
            'quiet_hours' => [
                'start' => '22:00',
                'end' => '07:00',
            ]
        ]);
    }

    /**
     * Clear quiet hours.
     */
    public function clearQuietHours(): void
    {
        $this->update(['quiet_hours' => null]);
    }
} 