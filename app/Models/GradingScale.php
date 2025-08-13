<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class GradingScale extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'type',
        'is_default',
        'is_active',
        'scale_ranges',
        'description',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'scale_ranges' => 'array',
    ];

    /**
     * Get the school that owns the grading scale.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get grade summaries using this grading scale.
     */
    public function gradeSummaries(): HasMany
    {
        return $this->hasMany(GradeSummary::class);
    }

    /**
     * Calculate grade for a given percentage.
     */
    public function calculateGrade(float $percentage): array
    {
        $ranges = $this->scale_ranges;
        
        foreach ($ranges as $range) {
            if ($percentage >= $range['min_percentage'] && 
                ($range['max_percentage'] === null || $percentage <= $range['max_percentage'])) {
                return [
                    'letter_grade' => $range['letter_grade'],
                    'grade_points' => $range['grade_points'] ?? 0,
                    'description' => $range['description'] ?? null,
                    'status' => $range['status'] ?? 'pass',
                ];
            }
        }

        // Default fallback
        return [
            'letter_grade' => 'F',
            'grade_points' => 0,
            'description' => 'Fail',
            'status' => 'fail',
        ];
    }

    /**
     * Get the passing threshold for this grading scale.
     */
    public function getPassingThreshold(): float
    {
        $ranges = $this->scale_ranges;
        
        foreach ($ranges as $range) {
            if (($range['status'] ?? 'pass') === 'pass') {
                return $range['min_percentage'];
            }
        }
        
        return 40.0; // Default passing grade
    }

    /**
     * Validate scale ranges structure.
     */
    public function validateScaleRanges(): bool
    {
        if (!is_array($this->scale_ranges)) {
            return false;
        }

        foreach ($this->scale_ranges as $range) {
            $required = ['min_percentage', 'letter_grade'];
            foreach ($required as $field) {
                if (!isset($range[$field])) {
                    return false;
                }
            }
            
            // Validate percentage range
            if (!is_numeric($range['min_percentage']) || 
                $range['min_percentage'] < 0 || 
                $range['min_percentage'] > 100) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get formatted scale ranges for display.
     */
    public function getFormattedRangesAttribute(): array
    {
        return collect($this->scale_ranges)
            ->sortByDesc('min_percentage')
            ->map(function ($range) {
                $max = $range['max_percentage'] ?? 100;
                return [
                    'range' => "{$range['min_percentage']}% - {$max}%",
                    'letter_grade' => $range['letter_grade'],
                    'grade_points' => $range['grade_points'] ?? 'N/A',
                    'description' => $range['description'] ?? '',
                    'status' => $range['status'] ?? 'pass',
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Scope for active grading scales.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for default grading scale.
     */
    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope by school.
     */
    public function scopeBySchool(Builder $query, int $schoolId): Builder
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Set as default grading scale (ensures only one default per school).
     */
    public function setAsDefault(): void
    {
        // Remove default flag from other scales in the same school
        static::where('school_id', $this->school_id)
              ->where('id', '!=', $this->id)
              ->update(['is_default' => false]);
        
        // Set this as default
        $this->update(['is_default' => true]);
    }

    /**
     * Create default grading scale for a school.
     */
    public static function createDefault(int $schoolId): self
    {
        return static::create([
            'school_id' => $schoolId,
            'name' => 'Standard Grading Scale',
            'type' => 'percentage',
            'is_default' => true,
            'is_active' => true,
            'description' => 'Default percentage-based grading scale',
            'scale_ranges' => [
                ['min_percentage' => 90, 'max_percentage' => 100, 'letter_grade' => 'A+', 'grade_points' => 4.0, 'description' => 'Excellent', 'status' => 'pass'],
                ['min_percentage' => 80, 'max_percentage' => 89, 'letter_grade' => 'A', 'grade_points' => 3.7, 'description' => 'Very Good', 'status' => 'pass'],
                ['min_percentage' => 70, 'max_percentage' => 79, 'letter_grade' => 'B+', 'grade_points' => 3.3, 'description' => 'Good', 'status' => 'pass'],
                ['min_percentage' => 60, 'max_percentage' => 69, 'letter_grade' => 'B', 'grade_points' => 3.0, 'description' => 'Above Average', 'status' => 'pass'],
                ['min_percentage' => 50, 'max_percentage' => 59, 'letter_grade' => 'C+', 'grade_points' => 2.7, 'description' => 'Average', 'status' => 'pass'],
                ['min_percentage' => 40, 'max_percentage' => 49, 'letter_grade' => 'C', 'grade_points' => 2.3, 'description' => 'Below Average', 'status' => 'pass'],
                ['min_percentage' => 30, 'max_percentage' => 39, 'letter_grade' => 'D', 'grade_points' => 2.0, 'description' => 'Poor', 'status' => 'fail'],
                ['min_percentage' => 0, 'max_percentage' => 29, 'letter_grade' => 'F', 'grade_points' => 0.0, 'description' => 'Fail', 'status' => 'fail'],
            ],
        ]);
    }
} 