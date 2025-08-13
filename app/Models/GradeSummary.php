<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class GradeSummary extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_term_id',
        'grading_scale_id',
        'continuous_assessment_score',
        'continuous_assessment_percentage',
        'continuous_assessment_grade',
        'exam_score',
        'exam_percentage',
        'exam_grade',
        'total_score',
        'final_percentage',
        'final_grade',
        'grade_points',
        'status',
        'is_published',
        'published_at',
        'requires_fee_clearance',
        'remarks',
        'calculation_details',
    ];

    protected $casts = [
        'continuous_assessment_score' => 'decimal:2',
        'continuous_assessment_percentage' => 'decimal:2',
        'exam_score' => 'decimal:2',
        'exam_percentage' => 'decimal:2',
        'total_score' => 'decimal:2',
        'final_percentage' => 'decimal:2',
        'grade_points' => 'decimal:2',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'requires_fee_clearance' => 'boolean',
        'calculation_details' => 'array',
    ];

    /**
     * Get the student that owns the grade summary.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the subject that owns the grade summary.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the academic term that owns the grade summary.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the grading scale used for this summary.
     */
    public function gradingScale(): BelongsTo
    {
        return $this->belongsTo(GradingScale::class);
    }

    /**
     * Check if the grade summary is accessible based on fee payment status.
     */
    public function isAccessible(): bool
    {
        if (!$this->requires_fee_clearance) {
            return true;
        }

        return $this->student->hasPaidFees($this->academic_term_id);
    }

    /**
     * Calculate and update the grade summary from individual grades.
     */
    public function calculateFromGrades(): void
    {
        $grades = Grade::where('student_id', $this->student_id)
            ->where('subject_id', $this->subject_id)
            ->where('academic_term_id', $this->academic_term_id)
            ->with('assessmentType')
            ->get();

        if ($grades->isEmpty()) {
            return;
        }

        // Separate continuous assessment and exam grades
        $continuousGrades = $grades->filter(function ($grade) {
            return optional($grade->assessmentType)->is_continuous_assessment ?? 
                   in_array($grade->assessment_type, ['quiz', 'assignment', 'test', 'project']);
        });

        $examGrades = $grades->filter(function ($grade) {
            return optional($grade->assessmentType)->is_summative ?? 
                   in_array($grade->assessment_type, ['midterm', 'final', 'exam']);
        });

        // Calculate continuous assessment
        if ($continuousGrades->isNotEmpty()) {
            $this->calculateContinuousAssessment($continuousGrades);
        }

        // Calculate exam scores
        if ($examGrades->isNotEmpty()) {
            $this->calculateExamScores($examGrades);
        }

        // Calculate final grade
        $this->calculateFinalGrade();

        // Apply grading scale
        $this->applyGradingScale();

        $this->save();
    }

    /**
     * Calculate continuous assessment scores.
     */
    protected function calculateContinuousAssessment($grades): void
    {
        $totalWeight = 0;
        $weightedScore = 0;

        foreach ($grades as $grade) {
            $weight = $grade->weight ?? 1.0;
            $totalWeight += $weight;
            $weightedScore += ($grade->percentage * $weight);
        }

        if ($totalWeight > 0) {
            $this->continuous_assessment_percentage = $weightedScore / $totalWeight;
            $this->continuous_assessment_score = ($this->continuous_assessment_percentage / 100) * 100; // Assuming out of 100
        }
    }

    /**
     * Calculate exam scores.
     */
    protected function calculateExamScores($grades): void
    {
        $totalWeight = 0;
        $weightedScore = 0;

        foreach ($grades as $grade) {
            $weight = $grade->weight ?? 1.0;
            $totalWeight += $weight;
            $weightedScore += ($grade->percentage * $weight);
        }

        if ($totalWeight > 0) {
            $this->exam_percentage = $weightedScore / $totalWeight;
            $this->exam_score = ($this->exam_percentage / 100) * 100; // Assuming out of 100
        }
    }

    /**
     * Calculate final grade combining continuous assessment and exams.
     */
    protected function calculateFinalGrade(): void
    {
        $caWeight = 0.4; // 40% for continuous assessment
        $examWeight = 0.6; // 60% for exams
        
        $finalPercentage = 0;
        $hasCA = !is_null($this->continuous_assessment_percentage);
        $hasExam = !is_null($this->exam_percentage);

        if ($hasCA && $hasExam) {
            $finalPercentage = ($this->continuous_assessment_percentage * $caWeight) + 
                              ($this->exam_percentage * $examWeight);
        } elseif ($hasCA) {
            $finalPercentage = $this->continuous_assessment_percentage;
        } elseif ($hasExam) {
            $finalPercentage = $this->exam_percentage;
        }

        $this->final_percentage = $finalPercentage;
        $this->total_score = ($finalPercentage / 100) * 100; // Assuming out of 100

        // Store calculation details
        $this->calculation_details = [
            'ca_weight' => $caWeight,
            'exam_weight' => $examWeight,
            'ca_percentage' => $this->continuous_assessment_percentage,
            'exam_percentage' => $this->exam_percentage,
            'calculation_method' => $hasCA && $hasExam ? 'weighted_average' : 'single_component',
            'calculated_at' => now()->toISOString(),
        ];
    }

    /**
     * Apply grading scale to determine letter grade and grade points.
     */
    protected function applyGradingScale(): void
    {
        $gradingScale = $this->gradingScale ?? 
                       GradingScale::where('school_id', $this->student->user->school_id)
                                   ->where('is_default', true)
                                   ->first();

        if ($gradingScale && $this->final_percentage !== null) {
            $gradeInfo = $gradingScale->calculateGrade($this->final_percentage);
            
            $this->final_grade = $gradeInfo['letter_grade'];
            $this->grade_points = $gradeInfo['grade_points'];
            $this->status = $gradeInfo['status'];
            
            if (!$this->grading_scale_id) {
                $this->grading_scale_id = $gradingScale->id;
            }
        }
    }

    /**
     * Get formatted final score display.
     */
    public function getFormattedScoreAttribute(): string
    {
        if ($this->final_percentage !== null) {
            return "{$this->final_percentage}% ({$this->final_grade})";
        }
        return 'N/A';
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pass' => 'bg-success',
            'fail' => 'bg-danger',
            'incomplete' => 'bg-warning',
            default => 'bg-secondary',
        };
    }

    /**
     * Scope to get grade summaries accessible to fee-paying students.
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
     * Scope to get published grade summaries only.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter by academic term.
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
        return $query->where('status', 'pass');
    }

    /**
     * Scope to filter failing grades.
     */
    public function scopeFailing(Builder $query): Builder
    {
        return $query->where('status', 'fail');
    }

    /**
     * Publish the grade summary.
     */
    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    /**
     * Unpublish the grade summary.
     */
    public function unpublish(): void
    {
        $this->update([
            'is_published' => false,
            'published_at' => null,
        ]);
    }
} 