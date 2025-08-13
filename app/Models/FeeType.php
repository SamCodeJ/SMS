<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class FeeType extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'code',
        'description',
        'category',
        'is_mandatory',
        'is_recurring',
        'default_amount',
        'calculation_rules',
        'is_active',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'is_recurring' => 'boolean',
        'default_amount' => 'decimal:2',
        'calculation_rules' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the school that owns this fee type.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the fee structures for this fee type.
     */
    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class);
    }

    /**
     * Get active fee structures for this fee type.
     */
    public function activeFeeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class)->where('is_active', true);
    }

    /**
     * Scope to filter active fee types.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter mandatory fee types.
     */
    public function scopeMandatory(Builder $query): Builder
    {
        return $query->where('is_mandatory', true);
    }

    /**
     * Scope to filter recurring fee types.
     */
    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter by school.
     */
    public function scopeBySchool(Builder $query, int $schoolId): Builder
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Check if this fee type has complex calculation rules.
     */
    public function hasCalculationRules(): bool
    {
        return !empty($this->calculation_rules);
    }

    /**
     * Calculate amount based on rules if any.
     */
    public function calculateAmount(array $context = []): float
    {
        if (!$this->hasCalculationRules()) {
            return $this->default_amount ?? 0;
        }

        // Implement complex calculation logic based on rules
        $amount = $this->default_amount ?? 0;
        
        foreach ($this->calculation_rules as $rule) {
            $amount = $this->applyCalculationRule($rule, $amount, $context);
        }

        return $amount;
    }

    /**
     * Apply a specific calculation rule.
     */
    protected function applyCalculationRule(array $rule, float $amount, array $context): float
    {
        switch ($rule['type'] ?? '') {
            case 'percentage':
                return $amount * (1 + ($rule['value'] ?? 0) / 100);
            case 'fixed_addition':
                return $amount + ($rule['value'] ?? 0);
            case 'fixed_subtraction':
                return $amount - ($rule['value'] ?? 0);
            case 'conditional':
                return $this->applyConditionalRule($rule, $amount, $context);
            default:
                return $amount;
        }
    }

    /**
     * Apply conditional calculation rule.
     */
    protected function applyConditionalRule(array $rule, float $amount, array $context): float
    {
        $condition = $rule['condition'] ?? [];
        $field = $condition['field'] ?? '';
        $operator = $condition['operator'] ?? '';
        $value = $condition['value'] ?? '';

        if (!isset($context[$field])) {
            return $amount;
        }

        $fieldValue = $context[$field];
        $conditionMet = false;

        switch ($operator) {
            case '==':
                $conditionMet = $fieldValue == $value;
                break;
            case '>':
                $conditionMet = $fieldValue > $value;
                break;
            case '<':
                $conditionMet = $fieldValue < $value;
                break;
            case '>=':
                $conditionMet = $fieldValue >= $value;
                break;
            case '<=':
                $conditionMet = $fieldValue <= $value;
                break;
        }

        if ($conditionMet) {
            return $this->applyCalculationRule($rule['if_true'] ?? [], $amount, $context);
        } else {
            return $this->applyCalculationRule($rule['if_false'] ?? [], $amount, $context);
        }
    }

    /**
     * Get available categories.
     */
    public static function getCategories(): array
    {
        return [
            'academic' => 'Academic Fees',
            'transport' => 'Transport Fees',
            'boarding' => 'Boarding Fees',
            'meals' => 'Meals & Catering',
            'books' => 'Books & Materials',
            'activities' => 'Activities & Sports',
            'miscellaneous' => 'Miscellaneous',
        ];
    }

    /**
     * Get the category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return self::getCategories()[$this->category] ?? $this->category;
    }
} 