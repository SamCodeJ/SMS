<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Communication extends Model
{
    protected $fillable = [
        'sender_id',
        'school_id',
        'title',
        'message',
        'type',
        'priority',
        'target_audience',
        'target_classes',
        'target_users',
        'is_published',
        'published_at',
        'expires_at',
        'attachments',
        'requires_acknowledgment',
        'send_email',
        'send_sms',
        'scheduled_at',
    ];

    protected $casts = [
        'target_classes' => 'array',
        'target_users' => 'array',
        'attachments' => 'array',
        'is_published' => 'boolean',
        'requires_acknowledgment' => 'boolean',
        'send_email' => 'boolean',
        'send_sms' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'date',
        'scheduled_at' => 'datetime',
    ];

    /**
     * Get the sender of the communication.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the school that owns the communication.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get all acknowledgments for this communication.
     */
    public function acknowledgments(): HasMany
    {
        return $this->hasMany(CommunicationAcknowledgment::class);
    }

    /**
     * Get users who have acknowledged this communication.
     */
    public function acknowledgedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'communication_acknowledgments')
                    ->withPivot(['acknowledged_at', 'notes'])
                    ->withTimestamps();
    }

    /**
     * Get target classes for this communication.
     */
    public function targetClasses(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'communication_targets', 'communication_id', 'class_id');
    }

    /**
     * Check if the communication is active (not expired).
     */
    public function isActive(): bool
    {
        return $this->is_published && 
               (!$this->expires_at || $this->expires_at->isFuture());
    }

    /**
     * Check if communication is scheduled for future.
     */
    public function isScheduled(): bool
    {
        return $this->scheduled_at && $this->scheduled_at->isFuture();
    }

    /**
     * Get acknowledgment rate percentage.
     */
    public function getAcknowledgmentRateAttribute(): float
    {
        $totalTargets = $this->getTargetUsersCount();
        if ($totalTargets === 0) return 0;
        
        $acknowledged = $this->acknowledgments()->count();
        return ($acknowledged / $totalTargets) * 100;
    }

    /**
     * Get total count of target users.
     */
    public function getTargetUsersCount(): int
    {
        $count = 0;
        
        // Count specific target users
        if ($this->target_users) {
            $count += count($this->target_users);
        }
        
        // Count users in target classes
        if ($this->target_classes) {
            $count += Student::whereIn('class_id', $this->target_classes)->count();
        }
        
        // Count based on audience type
        switch ($this->target_audience) {
            case 'all_students':
                $count += Student::where('is_active', true)->count();
                break;
            case 'all_teachers':
                $count += Teacher::where('is_active', true)->count();
                break;
            case 'all_parents':
                $count += User::byRole('parent')->active()->count();
                break;
        }
        
        return $count;
    }

    /**
     * Get priority label.
     */
    public function getPriorityLabelAttribute(): string
    {
        return match($this->priority) {
            'high' => 'High Priority',
            'medium' => 'Medium Priority',
            'low' => 'Low Priority',
            default => 'Normal',
        };
    }

    /**
     * Get communication type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'announcement' => 'Announcement',
            'notice' => 'Notice',
            'reminder' => 'Reminder',
            'emergency' => 'Emergency Alert',
            'event' => 'Event Notification',
            default => 'General',
        };
    }

    /**
     * Scope to filter published communications.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter active communications.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_published', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>=', now());
                    });
    }

    /**
     * Scope to filter by communication type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter by priority.
     */
    public function scopeByPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope to filter communications requiring acknowledgment.
     */
    public function scopeRequiringAcknowledgment(Builder $query): Builder
    {
        return $query->where('requires_acknowledgment', true);
    }

    /**
     * Scope to filter by target audience.
     */
    public function scopeForAudience(Builder $query, string $audience): Builder
    {
        return $query->where('target_audience', $audience);
    }

    /**
     * Scope to filter recent communications.
     */
    public function scopeRecent(Builder $query, int $days = 7): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope to filter scheduled communications.
     */
    public function scopeScheduled(Builder $query): Builder
    {
        return $query->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '>', now());
    }

    /**
     * Scope to filter communications for a specific user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where(function ($q) use ($userId) {
            // Direct targeting
            $q->whereJsonContains('target_users', $userId)
              // Or by role-based targeting
              ->orWhereHas('sender', function ($userQuery) use ($userId) {
                  $userQuery->where('id', $userId);
              });
        });
    }

    /**
     * Scope to filter by class targeting.
     */
    public function scopeForClass(Builder $query, int $classId): Builder
    {
        return $query->whereJsonContains('target_classes', $classId);
    }
} 