<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ReportExecution extends Model
{
    protected $fillable = [
        'report_id',
        'schedule_id',
        'executed_by',
        'status',
        'parameters',
        'export_format',
        'file_path',
        'record_count',
        'started_at',
        'completed_at',
        'error_message',
    ];

    protected $casts = [
        'parameters' => 'array',
        'record_count' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the report this execution belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'report_id');
    }

    /**
     * Get the schedule this execution belongs to.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ReportSchedule::class, 'schedule_id');
    }

    /**
     * Get the user who executed this report.
     */
    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    /**
     * Scope for completed executions.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for failed executions.
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope for running executions.
     */
    public function scopeRunning(Builder $query): Builder
    {
        return $query->where('status', 'running');
    }

    /**
     * Scope for pending executions.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Mark execution as started.
     */
    public function markAsStarted(): void
    {
        $this->update([
            'status' => 'running',
            'started_at' => now(),
        ]);
    }

    /**
     * Mark execution as completed.
     */
    public function markAsCompleted(string $filePath, int $recordCount): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'file_path' => $filePath,
            'record_count' => $recordCount,
        ]);
    }

    /**
     * Mark execution as failed.
     */
    public function markAsFailed(string $errorMessage): void
    {
        $this->update([
            'status' => 'failed',
            'completed_at' => now(),
            'error_message' => $errorMessage,
        ]);
    }

    /**
     * Get execution duration.
     */
    public function getDuration(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }

        return $this->started_at->diffInSeconds($this->completed_at);
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDuration(): string
    {
        $duration = $this->getDuration();
        
        if ($duration === null) {
            return 'N/A';
        }

        if ($duration < 60) {
            return $duration . 's';
        }

        if ($duration < 3600) {
            return floor($duration / 60) . 'm ' . ($duration % 60) . 's';
        }

        $hours = floor($duration / 3600);
        $minutes = floor(($duration % 3600) / 60);
        $seconds = $duration % 60;

        return $hours . 'h ' . $minutes . 'm ' . $seconds . 's';
    }

    /**
     * Get file download URL.
     */
    public function getDownloadUrl(): ?string
    {
        if (!$this->file_path || $this->status !== 'completed') {
            return null;
        }

        return route('reports.download', ['execution' => $this->id]);
    }

    /**
     * Check if file exists.
     */
    public function fileExists(): bool
    {
        if (!$this->file_path) {
            return false;
        }

        return file_exists(storage_path('app/' . $this->file_path));
    }

    /**
     * Get file size.
     */
    public function getFileSize(): ?int
    {
        if (!$this->fileExists()) {
            return null;
        }

        return filesize(storage_path('app/' . $this->file_path));
    }

    /**
     * Get formatted file size.
     */
    public function getFormattedFileSize(): string
    {
        $size = $this->getFileSize();
        
        if ($size === null) {
            return 'N/A';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Get status badge color.
     */
    public function getStatusBadgeColor(): string
    {
        return match($this->status) {
            'completed' => 'success',
            'failed' => 'danger',
            'running' => 'warning',
            'pending' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Check if execution is in progress.
     */
    public function isInProgress(): bool
    {
        return in_array($this->status, ['pending', 'running']);
    }

    /**
     * Check if execution is finished.
     */
    public function isFinished(): bool
    {
        return in_array($this->status, ['completed', 'failed']);
    }
} 