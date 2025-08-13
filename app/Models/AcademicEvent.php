<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class AcademicEvent extends Model
{
    protected $fillable = [
        'school_id',
        'academic_term_id',
        'title',
        'description',
        'event_type',
        'priority',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'is_all_day',
        'location',
        'color_code',
        'is_recurring',
        'recurrence_type',
        'recurrence_interval',
        'recurrence_end_date',
        'recurrence_days',
        'target_roles',
        'target_classes',
        'send_notifications',
        'notification_days_before',
        'is_published',
        'published_at',
        'created_by',
        'updated_by',
        'notes',
        'is_active',
        'attachments',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_all_day' => 'boolean',
        'is_recurring' => 'boolean',
        'recurrence_days' => 'array',
        'target_roles' => 'array',
        'target_classes' => 'array',
        'send_notifications' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'is_active' => 'boolean',
        'attachments' => 'array',
        'recurrence_end_date' => 'date',
    ];

    /**
     * Get the school that owns the event.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the academic term that owns the event.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the user who created the event.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the event.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the notifications for this event.
     */
    public function notifications(): MorphMany
    {
        return $this->morphMany(CalendarNotification::class, 'notifiable');
    }

    /**
     * Get the classes related to this event.
     */
    public function classes()
    {
        if (empty($this->target_classes)) {
            return collect();
        }
        
        return SchoolClass::whereIn('id', $this->target_classes)->get();
    }

    /**
     * Get the duration of the event in minutes.
     */
    public function getDurationAttribute(): ?int
    {
        if ($this->is_all_day || !$this->start_time || !$this->end_time) {
            return null;
        }

        return Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));
    }

    /**
     * Get the formatted date range for display.
     */
    public function getDateRangeAttribute(): string
    {
        if ($this->start_date == $this->end_date) {
            return $this->start_date->format('M j, Y');
        }
        
        return $this->start_date->format('M j') . ' - ' . $this->end_date->format('M j, Y');
    }

    /**
     * Get the formatted time range for display.
     */
    public function getTimeRangeAttribute(): ?string
    {
        if ($this->is_all_day) {
            return 'All Day';
        }

        if (!$this->start_time || !$this->end_time) {
            return null;
        }

        return Carbon::parse($this->start_time)->format('H:i') . ' - ' . Carbon::parse($this->end_time)->format('H:i');
    }

    /**
     * Check if the event is currently active (happening now).
     */
    public function isCurrentlyActive(): bool
    {
        $now = now();
        
        if ($this->is_all_day) {
            return $now->between($this->start_date, $this->end_date);
        }

        $startDateTime = $this->start_date->setTimeFromTimeString($this->start_time->format('H:i:s'));
        $endDateTime = $this->end_date->setTimeFromTimeString($this->end_time->format('H:i:s'));
        
        return $now->between($startDateTime, $endDateTime);
    }

    /**
     * Check if the event is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->start_date->isFuture();
    }

    /**
     * Check if the event has passed.
     */
    public function isPast(): bool
    {
        return $this->end_date->isPast();
    }

    /**
     * Check if user should see this event based on roles and classes.
     */
    public function isVisibleToUser(User $user): bool
    {
        // Always visible to admins
        if ($user->role && $user->role->slug === 'super_admin') {
            return true;
        }

        // Check role-based visibility
        if (!empty($this->target_roles)) {
            if (!$user->role || !in_array($user->role->slug, $this->target_roles)) {
                return false;
            }
        }

        // Check class-based visibility
        if (!empty($this->target_classes)) {
            if ($user->hasRole('student') && $user->student) {
                return in_array($user->student->class_id, $this->target_classes);
            }
            
            if ($user->hasRole('teacher') && $user->teacher) {
                $teacherClasses = $user->teacher->classes->pluck('id')->toArray();
                return !empty(array_intersect($teacherClasses, $this->target_classes));
            }
            
            if ($user->hasRole('parent') && $user->studentParent) {
                $parentClasses = $user->studentParent->children->pluck('class_id')->toArray();
                return !empty(array_intersect($parentClasses, $this->target_classes));
            }
        }

        return true;
    }

    /**
     * Generate recurring event instances.
     */
    public function generateRecurringInstances($endDate = null): array
    {
        if (!$this->is_recurring) {
            return [];
        }

        $instances = [];
        $currentDate = $this->start_date->copy();
        $endDate = $endDate ?: ($this->recurrence_end_date ?: $this->start_date->copy()->addYear());
        $interval = $this->recurrence_interval ?: 1;

        while ($currentDate <= $endDate) {
            $instances[] = [
                'start_date' => $currentDate->copy(),
                'end_date' => $currentDate->copy()->addDays($this->start_date->diffInDays($this->end_date)),
                'title' => $this->title,
                'description' => $this->description,
                'event_type' => $this->event_type,
                'priority' => $this->priority,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'is_all_day' => $this->is_all_day,
                'location' => $this->location,
                'color_code' => $this->color_code,
            ];

            switch ($this->recurrence_type) {
                case 'daily':
                    $currentDate->addDays($interval);
                    break;
                case 'weekly':
                    if (!empty($this->recurrence_days)) {
                        // Handle specific weekdays
                        $nextWeekday = $this->getNextRecurrenceWeekday($currentDate);
                        if ($nextWeekday) {
                            $currentDate = $nextWeekday;
                        } else {
                            $currentDate->addWeeks($interval);
                        }
                    } else {
                        $currentDate->addWeeks($interval);
                    }
                    break;
                case 'monthly':
                    $currentDate->addMonths($interval);
                    break;
                case 'yearly':
                    $currentDate->addYears($interval);
                    break;
            }
        }

        return $instances;
    }

    /**
     * Get next recurrence weekday for weekly recurring events.
     */
    private function getNextRecurrenceWeekday($currentDate)
    {
        if (empty($this->recurrence_days)) {
            return null;
        }

        $currentWeekday = $currentDate->dayOfWeek === 0 ? 7 : $currentDate->dayOfWeek;
        $nextWeekdays = array_filter($this->recurrence_days, function($day) use ($currentWeekday) {
            return $day > $currentWeekday;
        });

        if (!empty($nextWeekdays)) {
            $nextDay = min($nextWeekdays);
            return $currentDate->copy()->addDays($nextDay - $currentWeekday);
        }

        return null;
    }

    /**
     * Scope to filter published events.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter active events.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by event type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('event_type', $type);
    }

    /**
     * Scope to filter by priority.
     */
    public function scopeByPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeBetweenDates(Builder $query, Carbon $startDate, Carbon $endDate): Builder
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($sq) use ($startDate, $endDate) {
                  $sq->where('start_date', '<=', $startDate)
                     ->where('end_date', '>=', $endDate);
              });
        });
    }

    /**
     * Scope to filter upcoming events.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>=', now()->toDateString());
    }

    /**
     * Scope to filter past events.
     */
    public function scopePast(Builder $query): Builder
    {
        return $query->where('end_date', '<', now()->toDateString());
    }

    /**
     * Scope to filter events visible to a specific user.
     */
    public function scopeVisibleToUser(Builder $query, User $user): Builder
    {
        if ($user->role && $user->role->slug === 'super_admin') {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            // Events with no specific targeting are visible to all
            $q->whereNull('target_roles')
              ->orWhereJsonLength('target_roles', 0);
            
            // Events targeting user's role
            if ($user->role) {
                $q->orWhereJsonContains('target_roles', $user->role->slug);
            }

            // Events targeting user's classes (for students, teachers, parents)
            if ($user->role && $user->role->slug === 'student' && $user->student) {
                $q->orWhereJsonContains('target_classes', $user->student->class_id);
            }
            
            if ($user->role && in_array($user->role->slug, ['subject_teacher', 'class_teacher']) && $user->teacher) {
                $teacherClasses = $user->teacher->classes->pluck('id')->toArray();
                foreach ($teacherClasses as $classId) {
                    $q->orWhereJsonContains('target_classes', $classId);
                }
            }
        });
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to filter current term events.
     */
    public function scopeCurrentTerm(Builder $query): Builder
    {
        return $query->whereHas('academicTerm', function ($q) {
            $q->where('is_current', true);
        });
    }
} 