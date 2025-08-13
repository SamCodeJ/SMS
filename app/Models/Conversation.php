<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Conversation extends Model
{
    protected $fillable = [
        'school_id',
        'title',
        'type',
        'participants',
        'created_by',
        'is_encrypted',
        'is_active',
        'last_message_at',
        'archived_at',
    ];

    protected $casts = [
        'participants' => 'array',
        'is_encrypted' => 'boolean',
        'is_active' => 'boolean',
        'last_message_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    /**
     * Get the school that owns the conversation.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the user who created the conversation.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all messages in this conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Get the latest message in this conversation.
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Get participant users.
     */
    public function participantUsers(): BelongsToMany
    {
        // Since we store participants as JSON, we need to use a custom implementation
        // This method is kept for compatibility but should be used carefully
        return $this->belongsToMany(User::class, 'conversation_participants', 'conversation_id', 'user_id');
    }

    /**
     * Get participant users using the JSON participants column.
     */
    public function getParticipantUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereIn('id', $this->participants)->get();
    }



    /**
     * Get conversation title with auto-generation for direct messages.
     */
    public function getTitleAttribute(): ?string
    {
        if ($this->attributes['title']) {
            return $this->attributes['title'];
        }

        // Auto-generate title for direct conversations
        if ($this->type === 'direct' && count($this->participants) === 2) {
            $participants = User::whereIn('id', $this->participants)->get();
            if ($participants->count() === 2) {
                return $participants->pluck('name')->implode(' & ');
            }
        }

        return null;
    }

    /**
     * Check if user is a participant in this conversation.
     */
    public function hasParticipant(int $userId): bool
    {
        return in_array($userId, $this->participants);
    }

    /**
     * Add a participant to the conversation.
     */
    public function addParticipant(int $userId): void
    {
        $participants = $this->participants;
        if (!in_array($userId, $participants)) {
            $participants[] = $userId;
            $this->update(['participants' => $participants]);
        }
    }

    /**
     * Remove a participant from the conversation.
     */
    public function removeParticipant(int $userId): void
    {
        $participants = array_filter($this->participants, fn($id) => $id !== $userId);
        $this->update(['participants' => array_values($participants)]);
    }

    /**
     * Get unread message count for a specific user.
     */
    public function getUnreadCountForUser(int $userId): int
    {
        return $this->messages()
                   ->where('sender_id', '!=', $userId)
                   ->where('is_read', false)
                   ->count();
    }

    /**
     * Mark all messages as read for a specific user.
     */
    public function markAsReadForUser(int $userId): void
    {
        $this->messages()
             ->where('sender_id', '!=', $userId)
             ->where('is_read', false)
             ->update(['is_read' => true, 'read_at' => now()]);
    }

    /**
     * Archive the conversation.
     */
    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    /**
     * Unarchive the conversation.
     */
    public function unarchive(): void
    {
        $this->update(['archived_at' => null]);
    }

    /**
     * Check if conversation is archived.
     */
    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * Get the other participants (excluding the specified user).
     */
    public function getOtherParticipants(int $userId): array
    {
        return array_filter($this->participants, fn($id) => $id !== $userId);
    }

    /**
     * Get conversation type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'direct' => 'Direct Message',
            'group' => 'Group Chat',
            'parent_teacher' => 'Parent-Teacher Conference',
            'class_discussion' => 'Class Discussion',
            default => 'Conversation',
        };
    }

    /**
     * Get conversation icon.
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'direct' => 'fas fa-user',
            'group' => 'fas fa-users',
            'parent_teacher' => 'fas fa-chalkboard-teacher',
            'class_discussion' => 'fas fa-comments',
            default => 'fas fa-comments',
        };
    }

    /**
     * Create a direct conversation between two users.
     */
    public static function createDirectConversation(int $user1Id, int $user2Id, int $schoolId): self
    {
        // Check if direct conversation already exists
        $existing = self::where('school_id', $schoolId)
                       ->where('type', 'direct')
                       ->where(function ($query) use ($user1Id, $user2Id) {
                           $query->whereJsonContains('participants', $user1Id)
                                 ->whereJsonContains('participants', $user2Id);
                       })
                       ->whereJsonLength('participants', 2)
                       ->first();

        if ($existing) {
            return $existing;
        }

        // Create new direct conversation
        return self::create([
            'school_id' => $schoolId,
            'type' => 'direct',
            'participants' => [$user1Id, $user2Id],
            'created_by' => $user1Id,
            'is_encrypted' => false,
        ]);
    }

    /**
     * Scope to filter conversations for a specific user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->whereJsonContains('participants', $userId);
    }

    /**
     * Scope to filter active conversations.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter conversations by type.
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter archived conversations.
     */
    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    /**
     * Scope to filter non-archived conversations.
     */
    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    /**
     * Scope to filter conversations with recent activity.
     */
    public function scopeWithRecentActivity(Builder $query, int $days = 7): Builder
    {
        return $query->where('last_message_at', '>=', now()->subDays($days));
    }

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($conversation) {
            // Set default values
            if (!$conversation->is_active) {
                $conversation->is_active = true;
            }
        });
    }
} 