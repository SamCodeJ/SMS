<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class FeeStructure extends Model
{
    protected $fillable = [
        'school_id',
        'academic_term_id',
        'fee_type_id',
        'school_class_id',
        'amount',
        'due_date',
        'allow_partial_payment',
        'late_fee_rate',
        'late_fee_grace_days',
        'discount_rate',
        'discount_days',
        'payment_schedule',
        'description',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'allow_partial_payment' => 'boolean',
        'late_fee_rate' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'payment_schedule' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the school that owns this fee structure.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the academic term that owns this fee structure.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the fee type that owns this fee structure.
     */
    public function feeType(): BelongsTo
    {
        return $this->belongsTo(FeeType::class);
    }

    /**
     * Get the school class that owns this fee structure.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Get the fee assignments for this fee structure.
     */
    public function feeAssignments(): HasMany
    {
        return $this->hasMany(FeeAssignment::class);
    }

    /**
     * Get active fee assignments for this fee structure.
     */
    public function activeFeeAssignments(): HasMany
    {
        return $this->hasMany(FeeAssignment::class)->where('status', 'active');
    }

    /**
     * Scope to filter active fee structures.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByAcademicTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to filter by fee type.
     */
    public function scopeByFeeType(Builder $query, int $feeTypeId): Builder
    {
        return $query->where('fee_type_id', $feeTypeId);
    }

    /**
     * Scope to filter by school class.
     */
    public function scopeBySchoolClass(Builder $query, int $classId): Builder
    {
        return $query->where('school_class_id', $classId);
    }

    /**
     * Scope to filter by school.
     */
    public function scopeBySchool(Builder $query, int $schoolId): Builder
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Scope to filter due within specified days.
     */
    public function scopeDueWithin(Builder $query, int $days): Builder
    {
        $date = Carbon::now()->addDays($days);
        return $query->where('due_date', '<=', $date);
    }

    /**
     * Scope to filter overdue structures.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('due_date', '<', Carbon::now());
    }

    /**
     * Check if this fee structure is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date->isPast();
    }

    /**
     * Check if early payment discount is available.
     */
    public function hasEarlyPaymentDiscount(): bool
    {
        return $this->discount_rate > 0 && $this->discount_days > 0;
    }

    /**
     * Check if early payment discount is still valid.
     */
    public function isEarlyPaymentDiscountValid(): bool
    {
        if (!$this->hasEarlyPaymentDiscount()) {
            return false;
        }

        $discountDeadline = $this->due_date->subDays($this->discount_days);
        return Carbon::now()->lte($discountDeadline);
    }

    /**
     * Calculate discount amount.
     */
    public function calculateDiscountAmount(): float
    {
        if (!$this->isEarlyPaymentDiscountValid()) {
            return 0;
        }

        return $this->amount * ($this->discount_rate / 100);
    }

    /**
     * Calculate late fee amount.
     */
    public function calculateLateFee(int $daysOverdue): float
    {
        if ($daysOverdue <= $this->late_fee_grace_days) {
            return 0;
        }

        $effectiveDaysOverdue = $daysOverdue - $this->late_fee_grace_days;
        return $this->amount * ($this->late_fee_rate / 100) * $effectiveDaysOverdue;
    }

    /**
     * Get the final amount after discounts/late fees.
     */
    public function getFinalAmount(int $daysOverdue = 0): float
    {
        $amount = $this->amount;
        
        if ($this->isEarlyPaymentDiscountValid()) {
            $amount -= $this->calculateDiscountAmount();
        } elseif ($daysOverdue > 0) {
            $amount += $this->calculateLateFee($daysOverdue);
        }

        return max(0, $amount);
    }

    /**
     * Check if payment schedule is configured.
     */
    public function hasPaymentSchedule(): bool
    {
        return !empty($this->payment_schedule);
    }

    /**
     * Get payment schedule installments.
     */
    public function getPaymentScheduleInstallments(): array
    {
        if (!$this->hasPaymentSchedule()) {
            return [];
        }

        return collect($this->payment_schedule)->map(function ($installment) {
            return [
                'amount' => $installment['amount'] ?? 0,
                'due_date' => Carbon::parse($installment['due_date']),
                'description' => $installment['description'] ?? '',
            ];
        })->toArray();
    }

    /**
     * Get days until due date.
     */
    public function getDaysUntilDueAttribute(): int
    {
        return max(0, Carbon::now()->diffInDays($this->due_date, false));
    }

    /**
     * Get days overdue.
     */
    public function getDaysOverdueAttribute(): int
    {
        return max(0, $this->due_date->diffInDays(Carbon::now()));
    }

    /**
     * Get assigned students count.
     */
    public function getAssignedStudentsCountAttribute(): int
    {
        return $this->activeFeeAssignments()->count();
    }

    /**
     * Get total revenue potential.
     */
    public function getTotalRevenuePotentialAttribute(): float
    {
        return $this->amount * $this->assigned_students_count;
    }
} 