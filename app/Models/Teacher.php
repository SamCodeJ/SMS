<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Builder;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'school_id',
        'employee_id',
        'qualification',
        'subject_specialty',
        'joining_date',
        'salary',
        'employment_status',
        'status',
        'certifications',
        'specializations',
        'department',
        'experience_years',
        'is_active',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary' => 'decimal:2',
        'certifications' => 'array',
        'specializations' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user that owns the teacher.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the school that owns the teacher.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the subjects assigned to this teacher through class-subject assignments.
     */
    public function classSubjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class);
    }

    /**
     * Get unique subjects this teacher teaches.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'class_subject', 'teacher_id', 'subject_id')
                    ->withPivot(['class_id', 'periods_per_week', 'status'])
                    ->withTimestamps()
                    ->distinct();
    }

    /**
     * Get classes this teacher teaches (through subject assignments).
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subject', 'teacher_id', 'class_id')
                    ->withPivot(['subject_id', 'periods_per_week', 'status'])
                    ->withTimestamps()
                    ->distinct();
    }

    /**
     * Get classes where this teacher is the class teacher.
     */
    public function classesAsClassTeacher(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'class_teacher_id');
    }

    /**
     * Get all students this teacher teaches (through class assignments).
     */
    public function students(): HasManyThrough
    {
        return $this->hasManyThrough(
            Student::class,
            ClassSubject::class,
            'teacher_id',
            'class_id',
            'id',
            'class_id'
        )->distinct();
    }

    /**
     * Get students where this teacher is the class teacher.
     */
    public function classStudents(): HasManyThrough
    {
        return $this->hasManyThrough(
            Student::class,
            SchoolClass::class,
            'class_teacher_id',
            'class_id',
            'id',
            'id'
        );
    }

    /**
     * Get timetable entries for this teacher.
     */
    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }

    /**
     * Get grades assigned by this teacher.
     */
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Get communications sent by this teacher.
     */
    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class, 'sender_id', 'user_id');
    }

    /**
     * Check if teacher teaches a specific subject.
     */
    public function teachesSubject(int $subjectId): bool
    {
        return $this->subjects()->where('subjects.id', $subjectId)->exists();
    }

    /**
     * Check if teacher teaches a specific class.
     */
    public function teachesClass(int $classId): bool
    {
        return $this->classes()->where('classes.id', $classId)->exists();
    }

    /**
     * Check if teacher is class teacher of a specific class.
     */
    public function isClassTeacherOf(int $classId): bool
    {
        return $this->classesAsClassTeacher()->where('id', $classId)->exists();
    }

    /**
     * Get teacher's workload (total periods per week).
     */
    public function getWorkloadAttribute(): int
    {
        return $this->classSubjects()->sum('periods_per_week');
    }

    /**
     * Get teacher's full name.
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->name;
    }

    /**
     * Get teacher's display name with title.
     */
    public function getDisplayNameAttribute(): string
    {
        return "Teacher {$this->user->name}";
    }

    /**
     * Get teacher's experience in years.
     */
    public function getExperienceAttribute(): int
    {
        return $this->joining_date->diffInYears(now());
    }

    /**
     * Accessor for formatted employee ID.
     */
    public function getFormattedEmployeeIdAttribute(): string
    {
        return strtoupper($this->employee_id);
    }

    /**
     * Mutator for employee ID.
     */
    public function setEmployeeIdAttribute($value): void
    {
        $this->attributes['employee_id'] = strtoupper($value);
    }

    /**
     * Scope to filter teachers by subject.
     */
    public function scopeBySubject(Builder $query, int $subjectId): Builder
    {
        return $query->whereHas('subjects', function ($q) use ($subjectId) {
            $q->where('subjects.id', $subjectId);
        });
    }

    /**
     * Scope to filter teachers by class.
     */
    public function scopeByClass(Builder $query, int $classId): Builder
    {
        return $query->whereHas('classes', function ($q) use ($classId) {
            $q->where('classes.id', $classId);
        });
    }

    /**
     * Scope to filter class teachers only.
     */
    public function scopeClassTeachers(Builder $query): Builder
    {
        return $query->whereHas('classesAsClassTeacher');
    }

    /**
     * Scope to filter active teachers.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter teachers by department.
     */
    public function scopeByDepartment(Builder $query, string $department): Builder
    {
        return $query->where('department', $department);
    }

    /**
     * Scope to filter teachers with high workload.
     */
    public function scopeHighWorkload(Builder $query, int $threshold = 25): Builder
    {
        return $query->whereHas('classSubjects', function ($q) use ($threshold) {
            $q->selectRaw('teacher_id, SUM(periods_per_week) as total_periods')
              ->groupBy('teacher_id')
              ->havingRaw('SUM(periods_per_week) >= ?', [$threshold]);
        });
    }
} 