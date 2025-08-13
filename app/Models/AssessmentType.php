<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class AssessmentType extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'code',
        'description',
        'default_weight',
        'is_continuous_assessment',
        'is_summative',
        'requires_fee_clearance',
        'category',
        'is_active',
    ];

    protected $casts = [
        'default_weight' => 'decimal:2',
        'is_continuous_assessment' => 'boolean',
        'is_summative' => 'boolean',
        'requires_fee_clearance' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the school that owns the assessment type.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get grades using this assessment type.
     */
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'assessment_type', 'code');
    }

    /**
     * Get the category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'formative' => 'Formative Assessment',
            'summative' => 'Summative Assessment',
            'diagnostic' => 'Diagnostic Assessment',
            default => 'General Assessment',
        };
    }

    /**
     * Check if this is a continuous assessment type.
     */
    public function isContinuous(): bool
    {
        return $this->is_continuous_assessment;
    }

    /**
     * Check if this is an exam-type assessment.
     */
    public function isExam(): bool
    {
        return $this->is_summative;
    }

    /**
     * Scope for active assessment types.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for continuous assessment types.
     */
    public function scopeContinuous(Builder $query): Builder
    {
        return $query->where('is_continuous_assessment', true);
    }

    /**
     * Scope for summative assessment types.
     */
    public function scopeSummative(Builder $query): Builder
    {
        return $query->where('is_summative', true);
    }

    /**
     * Scope by category.
     */
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope by school.
     */
    public function scopeBySchool(Builder $query, int $schoolId): Builder
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Create default assessment types for a school.
     */
    public static function createDefaults(int $schoolId): void
    {
        $defaults = [
            [
                'school_id' => $schoolId,
                'name' => 'Quiz',
                'code' => 'QUIZ',
                'description' => 'Short assessment on specific topics',
                'default_weight' => 0.10,
                'is_continuous_assessment' => true,
                'is_summative' => false,
                'requires_fee_clearance' => false,
                'category' => 'formative',
                'is_active' => true,
            ],
            [
                'school_id' => $schoolId,
                'name' => 'Assignment',
                'code' => 'ASSGN',
                'description' => 'Take-home or project-based assessment',
                'default_weight' => 0.15,
                'is_continuous_assessment' => true,
                'is_summative' => false,
                'requires_fee_clearance' => false,
                'category' => 'formative',
                'is_active' => true,
            ],
            [
                'school_id' => $schoolId,
                'name' => 'Class Test',
                'code' => 'TEST',
                'description' => 'In-class assessment covering multiple topics',
                'default_weight' => 0.20,
                'is_continuous_assessment' => true,
                'is_summative' => false,
                'requires_fee_clearance' => false,
                'category' => 'formative',
                'is_active' => true,
            ],
            [
                'school_id' => $schoolId,
                'name' => 'Midterm Exam',
                'code' => 'MIDTERM',
                'description' => 'Mid-semester comprehensive examination',
                'default_weight' => 0.25,
                'is_continuous_assessment' => false,
                'is_summative' => true,
                'requires_fee_clearance' => true,
                'category' => 'summative',
                'is_active' => true,
            ],
            [
                'school_id' => $schoolId,
                'name' => 'Final Exam',
                'code' => 'FINAL',
                'description' => 'End-of-term comprehensive examination',
                'default_weight' => 0.30,
                'is_continuous_assessment' => false,
                'is_summative' => true,
                'requires_fee_clearance' => true,
                'category' => 'summative',
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $assessment) {
            static::firstOrCreate(
                ['school_id' => $schoolId, 'code' => $assessment['code']],
                $assessment
            );
        }
    }
} 