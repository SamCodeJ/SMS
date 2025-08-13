<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ReportSchedule extends Model
{
    protected $fillable = [
        'name',
        'report_id',
        'created_by',
        'frequency',
        'schedule_config',
        'recipients',
        'export_formats',
        'filters_override',
        'is_active',
        'next_run_at',
        'last_run_at',
    ];

    protected $casts = [
        'schedule_config' => 'array',
        'recipients' => 'array',
        'export_formats' => 'array',
        'filters_override' => 'array',
        'is_active' => 'boolean',
        'next_run_at' => 'datetime',
        'last_run_at' => 'datetime',
    ];

    /**
     * Get the report this schedule belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'report_id');
    }

    /**
     * Get the user who created this schedule.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all executions for this schedule.
     */
    public function executions(): HasMany
    {
        return $this->hasMany(ReportExecution::class, 'schedule_id');
    }

    /**
     * Scope for active schedules.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for schedules due to run.
     */
    public function scopeDueToRun(Builder $query): Builder
    {
        return $query->where('is_active', true)
                     ->where('next_run_at', '<=', now());
    }

    /**
     * Calculate the next run time based on frequency.
     */
    public function calculateNextRun(): void
    {
        $now = Carbon::now();
        
        $nextRun = match($this->frequency) {
            'daily' => $now->addDay(),
            'weekly' => $now->addWeek(),
            'monthly' => $now->addMonth(),
            'quarterly' => $now->addMonths(3),
            'yearly' => $now->addYear(),
            default => $now->addDay(),
        };

        // Apply custom schedule config if available
        if (!empty($this->schedule_config)) {
            $config = $this->schedule_config;
            
            if (isset($config['time'])) {
                $nextRun->setTimeFromTimeString($config['time']);
            }
            
            if (isset($config['day_of_week']) && $this->frequency === 'weekly') {
                $nextRun->startOfWeek()->addDays($config['day_of_week']);
            }
            
            if (isset($config['day_of_month']) && $this->frequency === 'monthly') {
                $nextRun->day($config['day_of_month']);
            }
        }

        $this->next_run_at = $nextRun;
        $this->save();
    }

    /**
     * Mark as executed.
     */
    public function markAsExecuted(): void
    {
        $this->last_run_at = now();
        $this->calculateNextRun();
    }

    /**
     * Get formatted frequency.
     */
    public function getFormattedFrequency(): string
    {
        return ucfirst($this->frequency);
    }

    /**
     * Get recipients list.
     */
    public function getRecipientsList(): array
    {
        return $this->recipients ?? [];
    }

    /**
     * Add recipient.
     */
    public function addRecipient(string $email): void
    {
        $recipients = $this->recipients ?? [];
        if (!in_array($email, $recipients)) {
            $recipients[] = $email;
            $this->recipients = $recipients;
            $this->save();
        }
    }

    /**
     * Remove recipient.
     */
    public function removeRecipient(string $email): void
    {
        $recipients = $this->recipients ?? [];
        if (($key = array_search($email, $recipients)) !== false) {
            unset($recipients[$key]);
            $this->recipients = array_values($recipients);
            $this->save();
        }
    }
} 