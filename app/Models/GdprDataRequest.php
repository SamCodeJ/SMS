<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class GdprDataRequest extends Model
{
    protected $fillable = [
        'user_id',
        'requested_by',
        'request_type',
        'description',
        'status',
        'rejection_reason',
        'requested_data_types',
        'requested_at',
        'due_date',
        'processed_at',
        'completed_at',
        'export_file_path',
        'processing_notes',
        'processed_by',
        'is_verified',
        'verified_at',
        'metadata',
    ];

    protected $casts = [
        'requested_data_types' => 'array',
        'requested_at' => 'datetime',
        'due_date' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Get the user this request is for.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who made the request.
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * Get the user who processed the request.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope for pending requests.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for overdue requests.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('due_date', '<', now())
                    ->whereNotIn('status', ['completed', 'cancelled']);
    }

    /**
     * Scope for specific request type.
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('request_type', $type);
    }

    /**
     * Scope for verified requests.
     */
    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    /**
     * Check if request is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date && 
               $this->due_date->isPast() && 
               !in_array($this->status, ['completed', 'cancelled']);
    }

    /**
     * Check if request can be processed.
     */
    public function canBeProcessed(): bool
    {
        return $this->is_verified && 
               in_array($this->status, ['pending', 'processing']);
    }

    /**
     * Mark request as verified.
     */
    public function verify(): bool
    {
        return $this->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    /**
     * Start processing the request.
     */
    public function startProcessing(User $processor): bool
    {
        if (!$this->canBeProcessed()) {
            return false;
        }

        return $this->update([
            'status' => 'processing',
            'processed_by' => $processor->id,
            'processed_at' => now(),
        ]);
    }

    /**
     * Complete the request.
     */
    public function complete(string $notes = null, string $filePath = null): bool
    {
        return $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'processing_notes' => $notes,
            'export_file_path' => $filePath,
        ]);
    }

    /**
     * Reject the request.
     */
    public function reject(string $reason): bool
    {
        return $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'completed_at' => now(),
        ]);
    }

    /**
     * Cancel the request.
     */
    public function cancel(): bool
    {
        return $this->update([
            'status' => 'cancelled',
            'completed_at' => now(),
        ]);
    }

    /**
     * Get days until due date.
     */
    public function getDaysUntilDueAttribute(): ?int
    {
        if (!$this->due_date) {
            return null;
        }

        return now()->diffInDays($this->due_date, false);
    }

    /**
     * Get request type label.
     */
    public function getRequestTypeLabel(): string
    {
        return match($this->request_type) {
            'access' => 'Right to Access',
            'rectification' => 'Right to Rectification',
            'erasure' => 'Right to Erasure (Right to be Forgotten)',
            'restrict' => 'Right to Restrict Processing',
            'portability' => 'Right to Data Portability',
            'object' => 'Right to Object',
            default => ucfirst($this->request_type),
        };
    }

    /**
     * Get status label with color.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'completed' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($request) {
            $request->requested_at = $request->requested_at ?? now();
            $request->due_date = $request->due_date ?? now()->addDays(30);
        });
    }
} 