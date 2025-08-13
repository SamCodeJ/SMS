<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ReportCard extends Model
{
    protected $fillable = [
        'student_id',
        'academic_term_id',
        'generated_by',
        'template_version',
        'overall_average',
        'overall_grade',
        'overall_gpa',
        'class_position',
        'total_students',
        'class_average',
        'days_present',
        'days_absent',
        'total_school_days',
        'attendance_percentage',
        'overall_conduct',
        'overall_effort',
        'achievements',
        'areas_for_improvement',
        'fees_cleared',
        'outstanding_fees',
        'status',
        'is_published',
        'published_at',
        'pdf_path',
        'reviewed_by',
        'reviewed_at',
        'approved_by',
        'approved_at',
        'review_notes',
        'next_term_begins',
        'next_term_subjects',
    ];

    protected $casts = [
        'overall_average' => 'decimal:2',
        'overall_gpa' => 'decimal:2',
        'class_average' => 'decimal:2',
        'attendance_percentage' => 'decimal:2',
        'overall_conduct' => 'decimal:1',
        'overall_effort' => 'decimal:1',
        'outstanding_fees' => 'decimal:2',
        'fees_cleared' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'next_term_begins' => 'date',
    ];

    /**
     * Get the student this report card belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the academic term for this report card.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the user who generated this report card.
     */
    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Get the user who reviewed this report card.
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the user who approved this report card.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Calculate and update report card data.
     */
    public function calculateData(): void
    {
        // Get all published grade summaries for this student and term
        $gradeSummaries = GradeSummary::where('student_id', $this->student_id)
            ->where('academic_term_id', $this->academic_term_id)
            ->where('is_published', true)
            ->accessible()
            ->with(['subject'])
            ->get();

        if ($gradeSummaries->isEmpty()) {
            return;
        }

        // Calculate overall averages
        $totalPercentage = $gradeSummaries->sum('final_percentage');
        $totalSubjects = $gradeSummaries->count();
        $this->overall_average = $totalPercentage / $totalSubjects;

        // Calculate overall GPA
        $totalGradePoints = $gradeSummaries->sum('grade_points');
        $this->overall_gpa = $totalGradePoints / $totalSubjects;

        // Determine overall grade
        $this->overall_grade = $this->calculateLetterGrade($this->overall_average);

        // Calculate class position and class average
        $this->calculateClassRanking();

        // Calculate attendance
        $this->calculateAttendance();

        // Calculate conduct and effort
        $this->calculateConductAndEffort();

        // Check fee status
        $this->checkFeeStatus();

        $this->save();
    }

    /**
     * Calculate letter grade from percentage.
     */
    protected function calculateLetterGrade(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'A+',
            $percentage >= 80 => 'A',
            $percentage >= 70 => 'B+',
            $percentage >= 60 => 'B',
            $percentage >= 50 => 'C+',
            $percentage >= 40 => 'C',
            $percentage >= 30 => 'D',
            default => 'F',
        };
    }

    /**
     * Calculate class ranking and position.
     */
    protected function calculateClassRanking(): void
    {
        $student = $this->student;
        $classId = $student->class_id;

        // Get all students in the same class with their averages for this term
        $classAverages = GradeSummary::whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->where('academic_term_id', $this->academic_term_id)
            ->where('is_published', true)
            ->accessible()
            ->select('student_id')
            ->selectRaw('AVG(final_percentage) as average')
            ->groupBy('student_id')
            ->orderByDesc('average')
            ->get();

        $this->total_students = $classAverages->count();
        $this->class_average = $classAverages->avg('average');

        // Find position
        $position = $classAverages->search(function ($item) {
            return $item->student_id == $this->student_id;
        });

        $this->class_position = $position !== false ? $position + 1 : null;
    }

    /**
     * Calculate attendance information.
     */
    protected function calculateAttendance(): void
    {
        // This would need integration with an attendance system
        // For now, we'll set defaults or calculate from existing data
        $academicTerm = $this->academicTerm;
        $termDays = $academicTerm->start_date->diffInWeekdays($academicTerm->end_date);
        
        $this->total_school_days = $termDays;
        // You would integrate with actual attendance data here
        $this->days_present = $termDays; // Default to perfect attendance
        $this->days_absent = 0;
        $this->attendance_percentage = 100.0;
    }

    /**
     * Calculate overall conduct and effort from teacher comments.
     */
    protected function calculateConductAndEffort(): void
    {
        $comments = TeacherComment::where('student_id', $this->student_id)
            ->where('academic_term_id', $this->academic_term_id)
            ->approved()
            ->get();

        if ($comments->isNotEmpty()) {
            $conductGrades = $comments->whereNotNull('conduct_grade');
            $effortGrades = $comments->whereNotNull('effort_grade');

            $this->overall_conduct = $conductGrades->isNotEmpty() 
                ? $conductGrades->avg('conduct_grade') 
                : null;

            $this->overall_effort = $effortGrades->isNotEmpty() 
                ? $effortGrades->avg('effort_grade') 
                : null;
        }
    }

    /**
     * Check fee payment status.
     */
    protected function checkFeeStatus(): void
    {
        $student = $this->student;
        $this->fees_cleared = $student->hasPaidFees($this->academic_term_id);
        $this->outstanding_fees = $student->getFeeBalance($this->academic_term_id);
    }

    /**
     * Publish the report card.
     */
    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'published_at' => now(),
            'status' => 'distributed',
        ]);
    }

    /**
     * Unpublish the report card.
     */
    public function unpublish(): void
    {
        $this->update([
            'is_published' => false,
            'published_at' => null,
            'status' => 'draft',
        ]);
    }

    /**
     * Mark as reviewed.
     */
    public function markAsReviewed(User $reviewer, ?string $notes = null): void
    {
        $this->update([
            'status' => 'reviewed',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'review_notes' => $notes,
        ]);
    }

    /**
     * Approve the report card.
     */
    public function approve(User $approver): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);
    }

    /**
     * Get the PDF file path.
     */
    public function getPdfUrlAttribute(): ?string
    {
        return $this->pdf_path ? Storage::url($this->pdf_path) : null;
    }

    /**
     * Delete the PDF file.
     */
    public function deletePdf(): void
    {
        if ($this->pdf_path && Storage::exists($this->pdf_path)) {
            Storage::delete($this->pdf_path);
        }
        
        $this->update(['pdf_path' => null]);
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-secondary',
            'reviewed' => 'bg-warning',
            'approved' => 'bg-success',
            'distributed' => 'bg-primary',
            default => 'bg-secondary',
        };
    }

    /**
     * Get formatted position display.
     */
    public function getFormattedPositionAttribute(): string
    {
        if (!$this->class_position || !$this->total_students) {
            return 'N/A';
        }

        $suffix = match ($this->class_position % 10) {
            1 => 'st',
            2 => 'nd',
            3 => 'rd',
            default => 'th',
        };

        return "{$this->class_position}{$suffix} out of {$this->total_students}";
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter published report cards.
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
} 