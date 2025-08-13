<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class TeacherComment extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'academic_term_id',
        'subject_id',
        'comment_type',
        'comment',
        'recommendation',
        'conduct_grade',
        'effort_grade',
        'attendance_rating',
        'approved',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'conduct_grade' => 'decimal:1',
        'effort_grade' => 'decimal:1',
        'approved' => 'boolean',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the student this comment belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the teacher who wrote this comment.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the academic term for this comment.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the subject this comment is for (if applicable).
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the user who approved this comment.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Approve this comment.
     */
    public function approve(User $approver): void
    {
        $this->update([
            'approved' => true,
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);
    }

    /**
     * Unapprove this comment.
     */
    public function unapprove(): void
    {
        $this->update([
            'approved' => false,
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    /**
     * Get formatted conduct grade.
     */
    public function getFormattedConductGradeAttribute(): string
    {
        if (!$this->conduct_grade) return 'N/A';
        
        return match (true) {
            $this->conduct_grade >= 4.5 => 'Excellent',
            $this->conduct_grade >= 3.5 => 'Good',
            $this->conduct_grade >= 2.5 => 'Satisfactory',
            $this->conduct_grade >= 1.5 => 'Needs Improvement',
            default => 'Unsatisfactory',
        };
    }

    /**
     * Get formatted effort grade.
     */
    public function getFormattedEffortGradeAttribute(): string
    {
        if (!$this->effort_grade) return 'N/A';
        
        return match (true) {
            $this->effort_grade >= 4.5 => 'Excellent',
            $this->effort_grade >= 3.5 => 'Good',
            $this->effort_grade >= 2.5 => 'Satisfactory',
            $this->effort_grade >= 1.5 => 'Needs Improvement',
            default => 'Unsatisfactory',
        };
    }

    /**
     * Get formatted attendance rating.
     */
    public function getFormattedAttendanceRatingAttribute(): string
    {
        return match ($this->attendance_rating) {
            'excellent' => 'Excellent',
            'good' => 'Good',
            'satisfactory' => 'Satisfactory',
            'needs_improvement' => 'Needs Improvement',
            default => 'N/A',
        };
    }

    /**
     * Scope to filter by comment type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('comment_type', $type);
    }

    /**
     * Scope to filter approved comments.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approved', true);
    }

    /**
     * Scope to filter pending approval.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('approved', false);
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByAcademicTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to get subject comments.
     */
    public function scopeSubjectComments(Builder $query): Builder
    {
        return $query->where('comment_type', 'subject')
                     ->whereNotNull('subject_id');
    }

    /**
     * Scope to get class teacher comments.
     */
    public function scopeClassTeacherComments(Builder $query): Builder
    {
        return $query->where('comment_type', 'class_teacher');
    }

    /**
     * Scope to get head teacher comments.
     */
    public function scopeHeadTeacherComments(Builder $query): Builder
    {
        return $query->where('comment_type', 'head_teacher');
    }
} 