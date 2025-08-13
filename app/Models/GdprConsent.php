<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class GdprConsent extends Model
{
    protected $fillable = [
        'user_id',
        'consent_type',
        'consent_text',
        'is_granted',
        'granted_at',
        'withdrawn_at',
        'version',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected $casts = [
        'is_granted' => 'boolean',
        'granted_at' => 'datetime',
        'withdrawn_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Get the user who gave this consent.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for granted consents.
     */
    public function scopeGranted(Builder $query): Builder
    {
        return $query->where('is_granted', true)->whereNull('withdrawn_at');
    }

    /**
     * Scope for withdrawn consents.
     */
    public function scopeWithdrawn(Builder $query): Builder
    {
        return $query->where('is_granted', false)->orWhereNotNull('withdrawn_at');
    }

    /**
     * Scope for specific consent type.
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('consent_type', $type);
    }

    /**
     * Scope for specific version.
     */
    public function scopeVersion(Builder $query, string $version): Builder
    {
        return $query->where('version', $version);
    }

    /**
     * Check if consent is currently active.
     */
    public function isActive(): bool
    {
        return $this->is_granted && is_null($this->withdrawn_at);
    }

    /**
     * Grant consent.
     */
    public function grant(array $metadata = []): bool
    {
        return $this->update([
            'is_granted' => true,
            'granted_at' => now(),
            'withdrawn_at' => null,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'metadata' => array_merge($this->metadata ?? [], $metadata),
        ]);
    }

    /**
     * Withdraw consent.
     */
    public function withdraw(string $reason = null): bool
    {
        return $this->update([
            'is_granted' => false,
            'withdrawn_at' => now(),
            'metadata' => array_merge($this->metadata ?? [], [
                'withdrawal_reason' => $reason,
                'withdrawal_ip' => request()?->ip(),
                'withdrawal_user_agent' => request()?->userAgent(),
            ]),
        ]);
    }

    /**
     * Get consent duration in days.
     */
    public function getDurationAttribute(): ?int
    {
        if (!$this->granted_at) {
            return null;
        }

        $endDate = $this->withdrawn_at ?? now();
        return $this->granted_at->diffInDays($endDate);
    }

    /**
     * Get consent status label.
     */
    public function getStatusLabelAttribute(): string
    {
        if ($this->isActive()) {
            return 'Active';
        }

        if ($this->withdrawn_at) {
            return 'Withdrawn';
        }

        return 'Not Granted';
    }

    /**
     * Get consent type label.
     */
    public function getTypeLabel(): string
    {
        return match($this->consent_type) {
            'cookies' => 'Cookie Consent',
            'data_processing' => 'Data Processing Consent',
            'marketing' => 'Marketing Communications',
            'analytics' => 'Analytics Tracking',
            'third_party' => 'Third-party Data Sharing',
            'essential' => 'Essential Services',
            default => ucfirst(str_replace('_', ' ', $this->consent_type)),
        };
    }
} 