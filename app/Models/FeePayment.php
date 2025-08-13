<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FeePayment extends Model
{
    protected $fillable = [
        'student_id',
        'academic_term_id',
        'fee_assignment_id',
        'payment_reference',
        'amount_due',
        'amount_paid',
        'balance',
        'status',
        'due_date',
        'payment_date',
        'payment_method',
        'transaction_id',
        'payment_description',
        'notes',
        'late_fee',
        'discount_amount',
        'waiver_amount',
        'payment_schedule',
        'auto_calculate_late_fee',
        'last_reminder_sent',
        'reminder_count',
        'restrict_academic_access',
        'payment_instructions',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'waiver_amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
        'payment_schedule' => 'array',
        'auto_calculate_late_fee' => 'boolean',
        'last_reminder_sent' => 'date',
        'restrict_academic_access' => 'boolean',
    ];

    /**
     * Get the student that owns the fee payment.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the academic term that owns the fee payment.
     */
    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    /**
     * Get the fee assignment that owns this fee payment.
     */
    public function feeAssignment(): BelongsTo
    {
        return $this->belongsTo(FeeAssignment::class);
    }

    /**
     * Get the payment transactions for this fee payment.
     */
    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Get completed payment transactions for this fee payment.
     */
    public function completedPaymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class)->where('status', 'completed');
    }

    /**
     * Get the financial records for this fee payment.
     */
    public function financialRecords(): HasMany
    {
        return $this->hasMany(FinancialRecord::class);
    }

    /**
     * Check if the fee payment is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'paid' && 
               $this->balance > 0 && 
               $this->due_date->isPast();
    }

    /**
     * Check if the fee is fully paid.
     */
    public function isFullyPaid(): bool
    {
        return $this->status === 'paid' && $this->balance <= 0;
    }

    /**
     * Check if the fee is partially paid.
     */
    public function isPartiallyPaid(): bool
    {
        return $this->amount_paid > 0 && $this->balance > 0;
    }

    /**
     * Calculate days overdue.
     */
    public function getDaysOverdueAttribute(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        return $this->due_date->diffInDays(now());
    }

    /**
     * Get the total amount including late fees.
     */
    public function getTotalAmountAttribute(): float
    {
        return $this->amount_due + $this->late_fee - $this->discount_amount - $this->waiver_amount;
    }

    /**
     * Get payment status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'paid' => 'Paid',
            'pending' => 'Pending',
            'overdue' => 'Overdue',
            'partial' => 'Partially Paid',
            'waived' => 'Waived',
            default => 'Unknown',
        };
    }

    /**
     * Get payment progress percentage.
     */
    public function getPaymentProgressAttribute(): float
    {
        if ($this->total_amount <= 0) return 100;
        
        return ($this->amount_paid / $this->total_amount) * 100;
    }

    /**
     * Calculate and update balance.
     */
    public function updateBalance(): void
    {
        $this->balance = $this->total_amount - $this->amount_paid;
        $this->status = $this->determineStatus();
        $this->save();
    }

    /**
     * Determine payment status based on amounts.
     */
    protected function determineStatus(): string
    {
        if ($this->balance <= 0) {
            return 'paid';
        }
        
        if ($this->amount_paid > 0) {
            return 'partial';
        }
        
        if ($this->isOverdue()) {
            return 'overdue';
        }
        
        return 'pending';
    }

    /**
     * Scope to filter paid fees.
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope to filter pending fees.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to filter overdue fees.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'overdue')
                    ->orWhere(function ($q) {
                        $q->where('status', '!=', 'paid')
                          ->where('balance', '>', 0)
                          ->where('due_date', '<', now());
                    });
    }

    /**
     * Scope to filter partially paid fees.
     */
    public function scopePartiallyPaid(Builder $query): Builder
    {
        return $query->where('status', 'partial')
                    ->orWhere(function ($q) {
                        $q->where('amount_paid', '>', 0)
                          ->where('balance', '>', 0);
                    });
    }

    /**
     * Scope to filter by academic term.
     */
    public function scopeByAcademicTerm(Builder $query, int $termId): Builder
    {
        return $query->where('academic_term_id', $termId);
    }

    /**
     * Scope to filter current term fees.
     */
    public function scopeCurrentTerm(Builder $query): Builder
    {
        return $query->whereHas('academicTerm', function ($q) {
            $q->where('is_current', true);
        });
    }

    /**
     * Scope to filter fees with outstanding balance.
     */
    public function scopeWithOutstandingBalance(Builder $query): Builder
    {
        return $query->where('balance', '>', 0);
    }

    /**
     * Scope to filter fees due within specified days.
     */
    public function scopeDueWithin(Builder $query, int $days): Builder
    {
        return $query->where('due_date', '<=', now()->addDays($days))
                    ->where('status', '!=', 'paid');
    }

    /**
     * Scope to filter by payment method.
     */
    public function scopeByPaymentMethod(Builder $query, string $method): Builder
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope to filter by fee assignment.
     */
    public function scopeByFeeAssignment(Builder $query, int $feeAssignmentId): Builder
    {
        return $query->where('fee_assignment_id', $feeAssignmentId);
    }

    /**
     * Scope to filter with restricted academic access.
     */
    public function scopeWithRestrictedAccess(Builder $query): Builder
    {
        return $query->where('restrict_academic_access', true);
    }

    /**
     * Scope to filter reminders due.
     */
    public function scopeRemindersDue(Builder $query): Builder
    {
        return $query->where('status', '!=', 'paid')
                    ->where('balance', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('last_reminder_sent')
                          ->orWhere('last_reminder_sent', '<', now()->subDays(7));
                    });
    }

    /**
     * Check if academic access should be restricted.
     */
    public function shouldRestrictAcademicAccess(): bool
    {
        return $this->restrict_academic_access && $this->isOverdue() && $this->balance > 0;
    }

    /**
     * Check if reminders are due.
     */
    public function isReminderDue(): bool
    {
        if ($this->isFullyPaid()) {
            return false;
        }

        if (!$this->last_reminder_sent) {
            return true;
        }

        return $this->last_reminder_sent->addDays(7)->isPast();
    }

    /**
     * Calculate late fee based on days overdue.
     */
    public function calculateLateFee(): float
    {
        if (!$this->auto_calculate_late_fee || !$this->isOverdue()) {
            return 0;
        }

        $feeStructure = $this->feeAssignment?->feeStructure;
        if (!$feeStructure) {
            return 0;
        }

        return $feeStructure->calculateLateFee($this->days_overdue);
    }

    /**
     * Apply late fee if eligible.
     */
    public function applyLateFee(): void
    {
        if (!$this->auto_calculate_late_fee) {
            return;
        }

        $lateFee = $this->calculateLateFee();
        if ($lateFee > 0 && $lateFee != $this->late_fee) {
            $this->late_fee = $lateFee;
            $this->updateBalance();
        }
    }

    /**
     * Record reminder sent.
     */
    public function recordReminderSent(): void
    {
        $this->last_reminder_sent = now();
        $this->reminder_count++;
        $this->save();
    }

    /**
     * Create a new payment transaction.
     */
    public function createPaymentTransaction(
        float $amount,
        string $paymentMethod,
        string $paymentGateway = null,
        array $metadata = []
    ): PaymentTransaction {
        $transaction = new PaymentTransaction();
        $transaction->fee_payment_id = $this->id;
        $transaction->transaction_reference = PaymentTransaction::generateTransactionReference();
        $transaction->amount = $amount;
        $transaction->payment_method = $paymentMethod;
        $transaction->payment_gateway = $paymentGateway;
        $transaction->metadata = $metadata;
        $transaction->initiated_at = now();
        $transaction->processed_by = Auth::id();
        $transaction->save();

        return $transaction;
    }

    /**
     * Process payment with transaction tracking.
     */
    public function processPayment(
        float $amount,
        string $paymentMethod,
        string $paymentGateway = null,
        array $gatewayResponse = [],
        array $metadata = []
    ): PaymentTransaction {
        $transaction = $this->createPaymentTransaction($amount, $paymentMethod, $paymentGateway, $metadata);
        
        if ($paymentMethod === 'cash' || $paymentMethod === 'bank_transfer') {
            // For manual payments, mark as completed immediately
            $transaction->markAsCompleted($gatewayResponse);
        } else {
            // For online payments, mark as processing
            $transaction->markAsProcessing();
        }

        return $transaction;
    }

    /**
     * Get payment summary.
     */
    public function getPaymentSummaryAttribute(): array
    {
        return [
            'reference' => $this->payment_reference,
            'amount_due' => $this->amount_due,
            'amount_paid' => $this->amount_paid,
            'balance' => $this->balance,
            'discount' => $this->discount_amount,
            'waiver' => $this->waiver_amount,
            'late_fee' => $this->late_fee,
            'total_transactions' => $this->paymentTransactions()->count(),
            'completed_transactions' => $this->completedPaymentTransactions()->count(),
            'last_payment_date' => $this->payment_date,
            'is_overdue' => $this->isOverdue(),
            'days_overdue' => $this->days_overdue,
            'payment_progress' => $this->payment_progress,
        ];
    }

    /**
     * Get the fee type name.
     */
    public function getFeeTypeNameAttribute(): string
    {
        return $this->feeAssignment?->feeStructure?->feeType?->name ?? 'N/A';
    }

    /**
     * Get the fee category.
     */
    public function getFeeCategoryAttribute(): string
    {
        return $this->feeAssignment?->feeStructure?->feeType?->category ?? 'N/A';
    }

    /**
     * Check if this fee payment has installments.
     */
    public function hasInstallments(): bool
    {
        return !empty($this->payment_schedule);
    }

    /**
     * Get installment schedule.
     */
    public function getInstallmentScheduleAttribute(): array
    {
        if (!$this->hasInstallments()) {
            return [];
        }

        return collect($this->payment_schedule)->map(function ($installment) {
            return [
                'amount' => $installment['amount'] ?? 0,
                'due_date' => Carbon::parse($installment['due_date']),
                'description' => $installment['description'] ?? '',
                'status' => $installment['status'] ?? 'pending',
            ];
        })->toArray();
    }

    /**
     * Check if can access academic resources.
     */
    public function canAccessAcademicResources(): bool
    {
        if (!$this->restrict_academic_access) {
            return true;
        }

        return $this->isFullyPaid() || !$this->isOverdue();
    }
} 