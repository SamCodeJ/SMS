<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Timetable extends Model
{
    protected $fillable = [
        'class_id',
        'subject_id',
        'teacher_id',
        'academic_term_id',
        'day_of_week',
        'start_time',
        'end_time',
        'room_number',
        'period_number',
        'period_type',
        'is_active',
        'notes',
        'recurring',
        'color_code',
        'version',
        'is_published',
        'published_at',
        'created_by',
        'updated_by',
        'room_capacity',
        'room_features',
        'is_break',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_active' => 'boolean',
        'recurring' => 'boolean',
        'is_published' => 'boolean',
        'is_break' => 'boolean',
        'published_at' => 'datetime',
        'room_features' => 'array',
    ];

    /**
     * Get the class that owns the timetable entry.
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the subject that owns the timetable entry.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the teacher that owns the timetable entry.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the academic term that owns the timetable entry.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Check if there's a scheduling conflict with another timetable entry.
     */
    public function hasConflict(): bool
    {
        return static::where('id', '!=', $this->id)
            ->where('day_of_week', $this->day_of_week)
            ->where('academic_term_id', $this->academic_term_id)
            ->where('is_active', true)
            ->where(function ($query) {
                // Check for teacher conflict
                $query->where('teacher_id', $this->teacher_id)
                    // Check for classroom conflict
                    ->orWhere('room_number', $this->room_number)
                    // Check for class conflict
                    ->orWhere('class_id', $this->class_id);
            })
            ->where(function ($query) {
                // Check time overlap
                $query->where(function ($q) {
                    $q->where('start_time', '<', $this->end_time)
                      ->where('end_time', '>', $this->start_time);
                });
            })
            ->exists();
    }

    /**
     * Get the duration of the class in minutes.
     */
    public function getDurationAttribute(): int
    {
        return Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));
    }

    /**
     * Get formatted time range.
     */
    public function getTimeRangeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('H:i') . ' - ' . Carbon::parse($this->end_time)->format('H:i');
    }

    /**
     * Get the day name.
     */
    public function getDayNameAttribute(): string
    {
        $days = [
            1 => 'Monday',
            2 => 'Tuesday', 
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday'
        ];

        return $days[$this->day_of_week] ?? 'Unknown';
    }

    /**
     * Get period display name.
     */
    public function getPeriodDisplayAttribute(): string
    {
        return "Period {$this->period_number}" . ($this->period_type ? " ({$this->period_type})" : '');
    }

    /**
     * Check if this is the current period.
     */
    public function isCurrentPeriod(): bool
    {
        $now = now();
        $currentTime = $now->format('H:i');
        $currentDay = $now->dayOfWeek === 0 ? 7 : $now->dayOfWeek; // Convert Sunday from 0 to 7

        return $this->day_of_week == $currentDay
            && $currentTime >= $this->start_time->format('H:i')
            && $currentTime <= $this->end_time->format('H:i')
            && $this->is_active;
    }

    /**
     * Check if this period is upcoming today.
     */
    public function isUpcomingToday(): bool
    {
        $now = now();
        $currentTime = $now->format('H:i');
        $currentDay = $now->dayOfWeek === 0 ? 7 : $now->dayOfWeek;

        return $this->day_of_week == $currentDay
            && $currentTime < $this->start_time->format('H:i')
            && $this->is_active;
    }

    /**
     * Scope to filter by day of week.
     */
    public function scopeByDay(Builder $query, int $dayOfWeek): Builder
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    /**
     * Scope to filter by class.
     */
    public function scopeByClass(Builder $query, int $classId): Builder
    {
        return $query->where('class_id', $classId);
    }

    /**
     * Scope to filter by teacher.
     */
    public function scopeByTeacher(Builder $query, int $teacherId): Builder
    {
        return $query->where('teacher_id', $teacherId);
    }

    /**
     * Scope to filter by subject.
     */
    public function scopeBySubject(Builder $query, int $subjectId): Builder
    {
        return $query->where('subject_id', $subjectId);
    }

    /**
     * Scope to filter active timetable entries.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get current academic term timetable.
     */
    public function scopeCurrentTerm(Builder $query): Builder
    {
        return $query->whereHas('academicTerm', function ($q) {
            $q->where('is_current', true);
        });
    }

    /**
     * Scope to filter by time range.
     */
    public function scopeByTimeRange(Builder $query, string $startTime, string $endTime): Builder
    {
        return $query->where('start_time', '>=', $startTime)
                    ->where('end_time', '<=', $endTime);
    }

    /**
     * Scope to get today's timetable.
     */
    public function scopeToday(Builder $query): Builder
    {
        $today = now()->dayOfWeek === 0 ? 7 : now()->dayOfWeek;
        return $query->where('day_of_week', $today);
    }

    /**
     * Scope to get current period.
     */
    public function scopeCurrentPeriod(Builder $query): Builder
    {
        $now = now();
        $currentTime = $now->format('H:i:s');
        $currentDay = $now->dayOfWeek === 0 ? 7 : $now->dayOfWeek;

        return $query->where('day_of_week', $currentDay)
                    ->where('start_time', '<=', $currentTime)
                    ->where('end_time', '>=', $currentTime)
                    ->where('is_active', true);
    }

    /**
     * Scope to order by time.
     */
    public function scopeOrderByTime(Builder $query): Builder
    {
        return $query->orderBy('day_of_week')->orderBy('start_time');
    }

    /**
     * Scope to detect conflicts.
     */
    public function scopeConflictsWith(Builder $query, int $dayOfWeek, string $startTime, string $endTime, ?int $excludeId = null): Builder
    {
        $query = $query->where('day_of_week', $dayOfWeek)
                      ->where('is_active', true)
                      ->where(function ($q) use ($startTime, $endTime) {
                          $q->where(function ($subQuery) use ($startTime, $endTime) {
                              $subQuery->where('start_time', '<', $endTime)
                                      ->where('end_time', '>', $startTime);
                          });
                      });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query;
    }
} 