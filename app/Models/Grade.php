<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_term_id',
        'teacher_id',
        'assessment_type',
        'score',
        'max_score',
        'percentage',
        'grade',
        'grade_points',
        'remarks',
        'assessment_date',
        'is_published',
        'published_at',
        'requires_fee_clearance',
        'assessment_criteria',
        'weight',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'percentage' => 'decimal:2',
        'grade_points' => 'decimal:2',
        'weight' => 'decimal:2',
        'assessment_date' => 'date',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'requires_fee_clearance' => 'boolean',
        'assessment_criteria' => 'array',
    ];

    /**
     * Get the student that owns the grade.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the subject that owns the grade.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the academic term that owns the grade.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the teacher that assigned the grade.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the assessment type that owns the grade.
     */
    public function assessmentType(): BelongsTo
    {
        return $this->belongsTo(AssessmentType::class, 'assessment_type', 'code');
    }

    /**
     * Check if the grade is accessible based on fee payment status.
     */
    public function isAccessible(): bool
    {
        if (!$this->requires_fee_clearance) {
            return true;
        }

        return $this->student->hasPaidFees($this->academic_term_id);
    }

    /**
     * Get the letter grade based on percentage.
     */
    public function getLetterGradeAttribute(): string
    {
        if ($this->percentage >= 90) return 'A+';
        if ($this->percentage >= 80) return 'A';
        if ($this->percentage >= 70) return 'B+';
        if ($this->percentage >= 60) return 'B';
        if ($this->percentage >= 50) return 'C+';
        if ($this->percentage >= 40) return 'C';
        if ($this->percentage >= 30) return 'D';
        return 'F';
    }

    /**
     * Get the grade points based on percentage.
     */
    public function getGradePointsAttribute(): float
    {
        return match (true) {
            $this->percentage >= 90 => 4.0,
            $this->percentage >= 80 => 3.7,
            $this->percentage >= 70 => 3.3,
            $this->percentage >= 60 => 3.0,
            $this->percentage >= 50 => 2.7,
            $this->percentage >= 40 => 2.3,
            $this->percentage >= 30 => 2.0,
            default => 0.0,
        };
    }

    /**
     * Get the grade status (pass/fail).
     */
    public function getStatusAttribute(): string
    {
        return $this->percentage >= 40 ? 'Pass' : 'Fail';
    }

    /**
     * Get formatted score display.
     */
    public function getFormattedScoreAttribute(): string
    {
        return "{$this->score}/{$this->max_score} ({$this->percentage}%)";
    }

    /**
     * Calculate and set percentage automatically.
     */
    protected function percentage(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value,
            set: fn ($value) => $value ?? ($this->max_score > 0 ? ($this->score / $this->max_score) * 100 : 0),
        );
    }

    /**
     * Calculate and set grade automatically.
     */
    protected function grade(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ?? $this->letter_grade,
            set: fn ($value) => $value ?? $this->letter_grade,
        );
    }

    /**
     * Scope to get grades accessible to fee-paying students.
     */
    public function scopeAccessible(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('requires_fee_clearance', false)
              ->orWhereHas('student', function ($sq) {
                  $sq->whereHas('feePayments', function ($fq) {
                      $fq->where('status', 'paid');
                  });
              });
        });
    }

    /**
     * Scope to get published grades only.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter grades by assessment type.
     */
    public function scopeByAssessmentType(Builder $query, string $type): Builder
    {
        return $query->where('assessment_type', $type);
    }

    /**
     * Scope to filter grades by academic term.
     */
    public function scopeByAcademicTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to filter passing grades.
     */
    public function scopePassing(Builder $query): Builder
    {
        return $query->where('percentage', '>=', 40);
    }

    /**
     * Scope to filter failing grades.
     */
    public function scopeFailing(Builder $query): Builder
    {
        return $query->where('percentage', '<', 40);
    }

    /**
     * Scope to filter grades by minimum percentage.
     */
    public function scopeByMinimumPercentage(Builder $query, float $percentage): Builder
    {
        return $query->where('percentage', '>=', $percentage);
    }

    /**
     * Scope to get recent grades.
     */
    public function scopeRecent(Builder $query, int $days = 30): Builder
    {
        return $query->where('assessment_date', '>=', now()->subDays($days));
    }

    /**
     * Scope for fee-cleared students only.
     */
    public function scopeFeeClearedStudents(Builder $query): Builder
    {
        return $query->whereHas('student', function ($q) {
            $q->whereHas('feePayments', function ($fq) {
                $fq->where('status', 'paid');
            });
        });
    }
} 