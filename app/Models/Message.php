<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'content',
        'encrypted_content',
        'reply_to_id',
        'priority',
        'is_encrypted',
        'is_read',
        'read_at',
        'edited_at',
        'notification_sent',
        'content_hash',
        'message_fingerprint',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
        'is_read' => 'boolean',
        'notification_sent' => 'boolean',
        'read_at' => 'datetime',
        'edited_at' => 'datetime',
    ];

    protected $appends = ['excerpt'];

    /**
     * Get the conversation this message belongs to.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Get the sender of this message.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the message this is a reply to.
     */
    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    /**
     * Get replies to this message.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Message::class, 'reply_to_id');
    }

    /**
     * Get attachments for this message.
     */
    public function messageAttachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class);
    }

    /**
     * Get the actual content (decrypt if encrypted).
     */
    public function getActualContentAttribute(): string
    {
        if ($this->is_encrypted && $this->encrypted_content) {
            try {
                return Crypt::decryptString($this->encrypted_content);
            } catch (\Exception $e) {
                return 'Message content cannot be decrypted';
            }
        }
        
        return $this->content ?? '';
    }

    /**
     * Get a short excerpt of the message.
     */
    public function getExcerptAttribute(): string
    {
        $content = $this->getActualContentAttribute();
        return Str::limit(strip_tags($content), 100);
    }

    /**
     * Check if message has attachments.
     */
    public function hasAttachments(): bool
    {
        return $this->messageAttachments()->count() > 0;
    }

    /**
     * Check if message can be edited.
     */
    public function canBeEdited(): bool
    {
        return $this->created_at->diffInMinutes(now()) <= 15;
    }

    /**
     * Check if message can be deleted.
     */
    public function canBeDeleted(): bool
    {
        return $this->created_at->diffInHours(now()) <= 24;
    }

    /**
     * Mark message as read.
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Scope for unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for messages with specific priority.
     */
    public function scopeWithPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope for recent messages.
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for messages by sender.
     */
    public function scopeBySender($query, int $senderId)
    {
        return $query->where('sender_id', $senderId);
    }

    /**
     * Get priority badge color.
     */
    public function getPriorityBadgeColorAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'danger',
            'high' => 'warning',
            'normal' => 'primary',
            'low' => 'secondary',
            default => 'primary',
        };
    }

    /**
     * Get formatted timestamp.
     */
    public function getFormattedTimestampAttribute(): string
    {
        $now = now();
        $messageTime = $this->created_at;

        if ($messageTime->isToday()) {
            return $messageTime->format('g:i A');
        } elseif ($messageTime->isYesterday()) {
            return 'Yesterday ' . $messageTime->format('g:i A');
        } elseif ($messageTime->isCurrentWeek()) {
            return $messageTime->format('l g:i A');
        } else {
            return $messageTime->format('M j, Y g:i A');
        }
    }

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($message) {
            // Generate message fingerprint for duplicate detection
            if (!$message->message_fingerprint) {
                $message->message_fingerprint = hash('sha256', 
                    $message->content . $message->sender_id . $message->conversation_id . now()->timestamp
                );
            }
        });
    }
} 