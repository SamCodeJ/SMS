<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class FeeAssignment extends Model
{
    protected $fillable = [
        'student_id',
        'fee_structure_id',
        'custom_amount',
        'discount_amount',
        'waiver_amount',
        'discount_reason',
        'waiver_reason',
        'custom_due_date',
        'status',
        'assigned_by',
    ];

    protected $casts = [
        'custom_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'waiver_amount' => 'decimal:2',
        'custom_due_date' => 'date',
    ];

    /**
     * Get the student that owns this fee assignment.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the fee structure that owns this fee assignment.
     */
    public function feeStructure(): BelongsTo
    {
        return $this->belongsTo(FeeStructure::class);
    }

    /**
     * Get the user who assigned this fee.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get the fee payment for this assignment.
     */
    public function feePayment(): HasOne
    {
        return $this->hasOne(FeePayment::class);
    }

    /**
     * Scope to filter active assignments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter waived assignments.
     */
    public function scopeWaived(Builder $query): Builder
    {
        return $query->where('status', 'waived');
    }

    /**
     * Scope to filter cancelled assignments.
     */
    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope to filter by student.
     */
    public function scopeByStudent(Builder $query, int $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope to filter by fee structure.
     */
    public function scopeByFeeStructure(Builder $query, int $feeStructureId): Builder
    {
        return $query->where('fee_structure_id', $feeStructureId);
    }

    /**
     * Get the effective amount for this assignment.
     */
    public function getEffectiveAmountAttribute(): float
    {
        if ($this->status === 'waived') {
            return 0;
        }

        $amount = $this->custom_amount ?? $this->feeStructure->amount;
        return max(0, $amount - $this->discount_amount - $this->waiver_amount);
    }

    /**
     * Get the effective due date for this assignment.
     */
    public function getEffectiveDueDateAttribute()
    {
        return $this->custom_due_date ?? $this->feeStructure->due_date;
    }

    /**
     * Check if this assignment has custom amount.
     */
    public function hasCustomAmount(): bool
    {
        return $this->custom_amount !== null;
    }

    /**
     * Check if this assignment has discount.
     */
    public function hasDiscount(): bool
    {
        return $this->discount_amount > 0;
    }

    /**
     * Check if this assignment has waiver.
     */
    public function hasWaiver(): bool
    {
        return $this->waiver_amount > 0;
    }

    /**
     * Check if this assignment has custom due date.
     */
    public function hasCustomDueDate(): bool
    {
        return $this->custom_due_date !== null;
    }

    /**
     * Get the total adjustments (discount + waiver).
     */
    public function getTotalAdjustmentsAttribute(): float
    {
        return $this->discount_amount + $this->waiver_amount;
    }

    /**
     * Get the adjustment percentage.
     */
    public function getAdjustmentPercentageAttribute(): float
    {
        $baseAmount = $this->custom_amount ?? $this->feeStructure->amount;
        
        if ($baseAmount <= 0) {
            return 0;
        }

        return ($this->total_adjustments / $baseAmount) * 100;
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Active',
            'waived' => 'Waived',
            'cancelled' => 'Cancelled',
            default => 'Unknown',
        };
    }

    /**
     * Create or update the corresponding fee payment.
     */
    public function createOrUpdateFeePayment(): FeePayment
    {
        // Always look for an existing payment for this student and term
        $feePayment = \App\Models\FeePayment::where('student_id', $this->student_id)
            ->where('academic_term_id', $this->feeStructure->academic_term_id)
            ->first();

        if (!$feePayment) {
            $feePayment = new \App\Models\FeePayment();
            $feePayment->payment_reference = $this->generatePaymentReference();
        }

        $feePayment->student_id = $this->student_id;
        $feePayment->academic_term_id = $this->feeStructure->academic_term_id;
        $feePayment->fee_assignment_id = $this->id;
        $feePayment->amount_due = $this->effective_amount;
        $feePayment->due_date = $this->effective_due_date;
        $feePayment->discount_amount = $this->discount_amount;
        $feePayment->waiver_amount = $this->waiver_amount;
        $feePayment->payment_description = $this->feeStructure->description ?? $this->feeStructure->feeType->name;
        $feePayment->status = $this->status === 'waived' ? 'waived' : 'pending';
        $feePayment->balance = $feePayment->amount_due - $feePayment->amount_paid;
        $feePayment->save();

        return $feePayment;
    }

    /**
     * Generate a unique payment reference.
     */
    protected function generatePaymentReference(): string
    {
        $prefix = 'FEE';
        $year = now()->year;
        $sequence = str_pad($this->id, 6, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$year}-{$sequence}";
    }

    /**
     * Apply discount to this assignment.
     */
    public function applyDiscount(float $amount, string $reason = null): void
    {
        $this->discount_amount = $amount;
        $this->discount_reason = $reason;
        $this->save();
        
        // Update corresponding fee payment
        if ($this->feePayment) {
            $this->createOrUpdateFeePayment();
        }
    }

    /**
     * Apply waiver to this assignment.
     */
    public function applyWaiver(float $amount, string $reason = null): void
    {
        $this->waiver_amount = $amount;
        $this->waiver_reason = $reason;
        $this->save();
        
        // Update corresponding fee payment
        if ($this->feePayment) {
            $this->createOrUpdateFeePayment();
        }
    }

    /**
     * Waive this assignment completely.
     */
    public function waive(string $reason = null): void
    {
        $this->status = 'waived';
        $this->waiver_reason = $reason;
        $this->save();
        
        // Update corresponding fee payment
        if ($this->feePayment) {
            $this->createOrUpdateFeePayment();
        }
    }

    /**
     * Cancel this assignment.
     */
    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->save();
        
        // Update corresponding fee payment status
        if ($this->feePayment) {
            $this->feePayment->status = 'cancelled';
            $this->feePayment->save();
        }
    }
} 