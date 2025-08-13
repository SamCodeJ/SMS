<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ReportShare extends Model
{
    protected $fillable = [
        'report_id',
        'shared_by',
        'shared_with',
        'permission_level',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Get the report this share belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'report_id');
    }

    /**
     * Get the user who shared the report.
     */
    public function sharedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shared_by');
    }

    /**
     * Get the user the report was shared with.
     */
    public function sharedWith(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shared_with');
    }

    /**
     * Scope for active shares.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for non-expired shares.
     */
    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope for expired shares.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereNotNull('expires_at')
                     ->where('expires_at', '<=', now());
    }

    /**
     * Check if share is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if share is valid.
     */
    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    /**
     * Get permission level label.
     */
    public function getPermissionLevelLabel(): string
    {
        return match($this->permission_level) {
            'view' => 'View Only',
            'edit' => 'Edit',
            'execute' => 'Execute',
            default => 'Unknown',
        };
    }

    /**
     * Revoke share.
     */
    public function revoke(): void
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Extend expiry date.
     */
    public function extendExpiry(int $days): void
    {
        $newExpiry = $this->expires_at 
            ? $this->expires_at->addDays($days) 
            : now()->addDays($days);

        $this->update(['expires_at' => $newExpiry]);
    }
} 