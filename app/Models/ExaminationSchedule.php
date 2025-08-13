<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ExaminationSchedule extends Model
{
    protected $fillable = [
        'school_id',
        'academic_term_id',
        'examination_name',
        'examination_type',
        'class_id',
        'subject_id',
        'teacher_id',
        'exam_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'room_number',
        'max_students',
        'student_list',
        'invigilators',
        'instructions',
        'materials_allowed',
        'materials_prohibited',
        'status',
        'total_marks',
        'passing_marks',
        'is_published',
        'published_at',
        'send_notifications',
        'notification_days_before',
        'special_requirements',
        'color_code',
        'is_active',
        'seating_arrangement',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'student_list' => 'array',
        'invigilators' => 'array',
        'materials_allowed' => 'array',
        'materials_prohibited' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'send_notifications' => 'boolean',
        'is_active' => 'boolean',
        'seating_arrangement' => 'array',
    ];

    /**
     * Get the school that owns the examination.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the academic term that owns the examination.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the class for this examination.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the subject for this examination.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the teacher responsible for this examination.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the user who created the examination.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the examination.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the notifications for this examination.
     */
    public function notifications(): MorphMany
    {
        return $this->morphMany(CalendarNotification::class, 'notifiable');
    }

    /**
     * Get the invigilator teachers.
     */
    public function invigilatorTeachers()
    {
        if (empty($this->invigilators)) {
            return collect();
        }
        
        return Teacher::whereIn('id', $this->invigilators)->with('user')->get();
    }

    /**
     * Get the students taking this examination.
     */
    public function students()
    {
        if (!empty($this->student_list)) {
            return Student::whereIn('id', $this->student_list)->with('user')->get();
        }
        
        if ($this->class_id) {
            return Student::where('class_id', $this->class_id)->with('user')->get();
        }
        
        return collect();
    }

    /**
     * Get the formatted time range for display.
     */
    public function getTimeRangeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('H:i') . ' - ' . Carbon::parse($this->end_time)->format('H:i');
    }

    /**
     * Get the formatted exam date and time.
     */
    public function getFormattedDateTimeAttribute(): string
    {
        return $this->exam_date->format('M j, Y') . ' at ' . $this->time_range;
    }

    /**
     * Check if the examination is currently active (happening now).
     */
    public function isCurrentlyActive(): bool
    {
        $now = now();
        $examDateTime = $this->exam_date->setTimeFromTimeString($this->start_time->format('H:i:s'));
        $endDateTime = $this->exam_date->setTimeFromTimeString($this->end_time->format('H:i:s'));
        
        return $now->between($examDateTime, $endDateTime);
    }

    /**
     * Check if the examination is upcoming.
     */
    public function isUpcoming(): bool
    {
        $examDateTime = $this->exam_date->setTimeFromTimeString($this->start_time->format('H:i:s'));
        return $examDateTime->isFuture();
    }

    /**
     * Check if the examination has passed.
     */
    public function isPast(): bool
    {
        $endDateTime = $this->exam_date->setTimeFromTimeString($this->end_time->format('H:i:s'));
        return $endDateTime->isPast();
    }

    /**
     * Check for scheduling conflicts with timetable or other exams.
     */
    public function hasConflicts(): array
    {
        $conflicts = [];

        // Check for room conflicts with other exams
        $roomConflicts = static::where('id', '!=', $this->id)
            ->where('exam_date', $this->exam_date)
            ->where('room_number', $this->room_number)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('start_time', '<', $this->end_time)
                      ->where('end_time', '>', $this->start_time);
                });
            })
            ->with(['subject', 'schoolClass'])
            ->get();

        if ($roomConflicts->count() > 0) {
            $conflicts['room'] = $roomConflicts;
        }

        // Check for teacher conflicts
        $teacherConflicts = static::where('id', '!=', $this->id)
            ->where('exam_date', $this->exam_date)
            ->where('teacher_id', $this->teacher_id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('start_time', '<', $this->end_time)
                      ->where('end_time', '>', $this->start_time);
                });
            })
            ->with(['subject', 'schoolClass'])
            ->get();

        if ($teacherConflicts->count() > 0) {
            $conflicts['teacher'] = $teacherConflicts;
        }

        // Check for class conflicts
        if ($this->class_id) {
            $classConflicts = static::where('id', '!=', $this->id)
                ->where('exam_date', $this->exam_date)
                ->where('class_id', $this->class_id)
                ->where('is_active', true)
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('start_time', '<', $this->end_time)
                          ->where('end_time', '>', $this->start_time);
                    });
                })
                ->with(['subject', 'teacher.user'])
                ->get();

            if ($classConflicts->count() > 0) {
                $conflicts['class'] = $classConflicts;
            }
        }

        return $conflicts;
    }

    /**
     * Get the calculated end time based on duration.
     */
    public function getCalculatedEndTimeAttribute(): Carbon
    {
        return Carbon::parse($this->start_time)->addMinutes($this->duration_minutes);
    }

    /**
     * Update duration when start/end times change.
     */
    public function updateDuration(): void
    {
        if ($this->start_time && $this->end_time) {
            $this->duration_minutes = Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));
            $this->save();
        }
    }

    /**
     * Generate seating arrangement.
     */
    public function generateSeatingArrangement(): array
    {
        $students = $this->students();
        $arrangement = [];
        
        if ($students->isEmpty()) {
            return $arrangement;
        }

        // Basic grid arrangement
        $rows = ceil(sqrt($students->count()));
        $cols = ceil($students->count() / $rows);
        
        $index = 0;
        for ($row = 1; $row <= $rows; $row++) {
            for ($col = 1; $col <= $cols; $col++) {
                if ($index < $students->count()) {
                    $student = $students[$index];
                    $arrangement[] = [
                        'row' => $row,
                        'column' => $col,
                        'student_id' => $student->id,
                        'student_name' => $student->user->name,
                        'roll_number' => $student->roll_number,
                    ];
                    $index++;
                }
            }
        }

        $this->update(['seating_arrangement' => $arrangement]);
        return $arrangement;
    }

    /**
     * Scope to filter published examinations.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter active examinations.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by examination type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('examination_type', $type);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeBetweenDates(Builder $query, Carbon $startDate, Carbon $endDate): Builder
    {
        return $query->whereBetween('exam_date', [$startDate, $endDate]);
    }

    /**
     * Scope to filter upcoming examinations.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('exam_date', '>=', now()->toDateString());
    }

    /**
     * Scope to filter past examinations.
     */
    public function scopePast(Builder $query): Builder
    {
        return $query->where('exam_date', '<', now()->toDateString());
    }

    /**
     * Scope to filter by class.
     */
    public function scopeByClass(Builder $query, int $classId): Builder
    {
        return $query->where('class_id', $classId);
    }

    /**
     * Scope to filter by subject.
     */
    public function scopeBySubject(Builder $query, int $subjectId): Builder
    {
        return $query->where('subject_id', $subjectId);
    }

    /**
     * Scope to filter by teacher.
     */
    public function scopeByTeacher(Builder $query, int $teacherId): Builder
    {
        return $query->where('teacher_id', $teacherId);
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to filter current term examinations.
     */
    public function scopeCurrentTerm(Builder $query): Builder
    {
        return $query->whereHas('academicTerm', function ($q) {
            $q->where('is_current', true);
        });
    }

    /**
     * Scope to order by exam date and time.
     */
    public function scopeOrderByDateTime(Builder $query): Builder
    {
        return $query->orderBy('exam_date')->orderBy('start_time');
    }
} 