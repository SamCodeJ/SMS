<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Attendance extends Model
{
    protected $table = 'attendance';
    
    protected $fillable = [
        'student_id',
        'class_id',
        'subject_id',
        'teacher_id',
        'academic_term_id',
        'attendance_date',
        'period_type',
        'period_number',
        'start_time',
        'end_time',
        'status',
        'notes',
        'arrival_time',
        'departure_time',
        'is_verified',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'arrival_time' => 'datetime',
        'departure_time' => 'datetime',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    /**
     * Get the student that owns the attendance record.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the class that owns the attendance record.
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the subject for this attendance record.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the teacher who marked the attendance.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the academic term for this attendance.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the user who verified this attendance.
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the status label for display.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'excused' => 'Excused',
            'sick' => 'Sick',
            'suspended' => 'Suspended',
            default => 'Unknown',
        };
    }

    /**
     * Get the status color for UI.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'present' => 'success',
            'absent' => 'danger',
            'late' => 'warning',
            'excused' => 'info',
            'sick' => 'secondary',
            'suspended' => 'dark',
            default => 'light',
        };
    }

    /**
     * Get the period display name.
     */
    public function getPeriodDisplayAttribute(): string
    {
        return match($this->period_type) {
            'full_day' => 'Full Day',
            'period' => "Period {$this->period_number}",
            'morning' => 'Morning Session',
            'afternoon' => 'Afternoon Session',
            default => 'Unknown',
        };
    }

    /**
     * Check if the attendance is marked as present.
     */
    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    /**
     * Check if the attendance is marked as absent.
     */
    public function isAbsent(): bool
    {
        return in_array($this->status, ['absent', 'suspended']);
    }

    /**
     * Check if the attendance is excused.
     */
    public function isExcused(): bool
    {
        return in_array($this->status, ['excused', 'sick']);
    }

    /**
     * Check if the student was late.
     */
    public function isLate(): bool
    {
        return $this->status === 'late';
    }

    /**
     * Verify the attendance record.
     */
    public function verify(User $user): void
    {
        $this->update([
            'is_verified' => true,
            'verified_by' => $user->id,
            'verified_at' => now(),
        ]);
    }

    /**
     * Unverify the attendance record.
     */
    public function unverify(): void
    {
        $this->update([
            'is_verified' => false,
            'verified_by' => null,
            'verified_at' => null,
        ]);
    }

    /**
     * Scope to filter by present status.
     */
    public function scopePresent(Builder $query): Builder
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope to filter by absent status.
     */
    public function scopeAbsent(Builder $query): Builder
    {
        return $query->whereIn('status', ['absent', 'suspended']);
    }

    /**
     * Scope to filter by late status.
     */
    public function scopeLate(Builder $query): Builder
    {
        return $query->where('status', 'late');
    }

    /**
     * Scope to filter by excused status.
     */
    public function scopeExcused(Builder $query): Builder
    {
        return $query->whereIn('status', ['excused', 'sick']);
    }

    /**
     * Scope to filter by verified status.
     */
    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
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
     * Scope to filter by period type.
     */
    public function scopeByPeriodType(Builder $query, string $periodType): Builder
    {
        return $query->where('period_type', $periodType);
    }

    /**
     * Scope to filter current term.
     */
    public function scopeCurrentTerm(Builder $query): Builder
    {
        return $query->whereHas('academicTerm', function ($q) {
            $q->where('is_current', true);
        });
    }

    /**
     * Scope to filter by this week.
     */
    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('attendance_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    /**
     * Scope to filter by this month.
     */
    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereBetween('attendance_date', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ]);
    }
} 