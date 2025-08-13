<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'fee_payment_id',
        'transaction_reference',
        'amount',
        'payment_method',
        'payment_gateway',
        'gateway_transaction_id',
        'status',
        'gateway_response',
        'failure_reason',
        'initiated_at',
        'completed_at',
        'failed_at',
        'metadata',
        'processed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
        'metadata' => 'array',
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    /**
     * Get the fee payment that owns this transaction.
     */
    public function feePayment(): BelongsTo
    {
        return $this->belongsTo(FeePayment::class);
    }

    /**
     * Get the user who processed this transaction.
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the payment receipt for this transaction.
     */
    public function paymentReceipt(): HasOne
    {
        return $this->hasOne(PaymentReceipt::class);
    }

    /**
     * Scope to filter completed transactions.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to filter pending transactions.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to filter processing transactions.
     */
    public function scopeProcessing(Builder $query): Builder
    {
        return $query->where('status', 'processing');
    }

    /**
     * Scope to filter failed transactions.
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope to filter by payment method.
     */
    public function scopeByPaymentMethod(Builder $query, string $method): Builder
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope to filter by payment gateway.
     */
    public function scopeByPaymentGateway(Builder $query, string $gateway): Builder
    {
        return $query->where('payment_gateway', $gateway);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeByDateRange(Builder $query, Carbon $startDate, Carbon $endDate): Builder
    {
        return $query->whereBetween('initiated_at', [$startDate, $endDate]);
    }

    /**
     * Check if the transaction is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the transaction is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the transaction is processing.
     */
    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    /**
     * Check if the transaction has failed.
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if the transaction is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if the transaction is refunded.
     */
    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            default => 'Unknown',
        };
    }

    /**
     * Get the payment method label.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'card' => 'Card Payment',
            'mobile_money' => 'Mobile Money',
            'online' => 'Online Payment',
            'cheque' => 'Cheque',
            default => ucfirst(str_replace('_', ' ', $this->payment_method)),
        };
    }

    /**
     * Get the duration in seconds.
     */
    public function getDurationAttribute(): ?int
    {
        if (!$this->initiated_at) {
            return null;
        }

        $endTime = $this->completed_at ?? $this->failed_at ?? now();
        return $this->initiated_at->diffInSeconds($endTime);
    }

    /**
     * Get the duration in human readable format.
     */
    public function getDurationHumanAttribute(): ?string
    {
        if (!$this->duration) {
            return null;
        }

        return $this->initiated_at->diffForHumans($this->completed_at ?? $this->failed_at ?? now());
    }

    /**
     * Mark transaction as processing.
     */
    public function markAsProcessing(): void
    {
        $this->status = 'processing';
        $this->save();
    }

    /**
     * Mark transaction as completed.
     */
    public function markAsCompleted(array $gatewayResponse = []): void
    {
        $this->status = 'completed';
        $this->completed_at = now();
        $this->gateway_response = $gatewayResponse;
        $this->save();

        // Update the fee payment
        $this->updateFeePayment();
    }

    /**
     * Mark transaction as failed.
     */
    public function markAsFailed(string $reason = null, array $gatewayResponse = []): void
    {
        $this->status = 'failed';
        $this->failed_at = now();
        $this->failure_reason = $reason;
        $this->gateway_response = $gatewayResponse;
        $this->save();
    }

    /**
     * Mark transaction as cancelled.
     */
    public function markAsCancelled(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }

    /**
     * Mark transaction as refunded.
     */
    public function markAsRefunded(): void
    {
        $this->status = 'refunded';
        $this->save();

        // Update the fee payment
        $this->updateFeePayment();
    }

    /**
     * Update the corresponding fee payment.
     */
    protected function updateFeePayment(): void
    {
        $feePayment = $this->feePayment;
        
        if (!$feePayment) {
            return;
        }

        // Calculate total paid amount from all completed transactions
        $totalPaid = $feePayment->paymentTransactions()
            ->where('status', 'completed')
            ->sum('amount');

        // Subtract refunded amounts
        $totalRefunded = $feePayment->paymentTransactions()
            ->where('status', 'refunded')
            ->sum('amount');

        $feePayment->amount_paid = $totalPaid - $totalRefunded;
        $feePayment->updateBalance();

        // Update payment date if this is the first successful payment
        if ($this->isCompleted() && !$feePayment->payment_date) {
            $feePayment->payment_date = $this->completed_at;
            $feePayment->save();
        }
    }

    /**
     * Generate a unique transaction reference.
     */
    public static function generateTransactionReference(): string
    {
        $prefix = 'TXN';
        $timestamp = now()->format('YmdHis');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$timestamp}-{$random}";
    }

    /**
     * Get available payment methods.
     */
    public static function getPaymentMethods(): array
    {
        return [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'card' => 'Card Payment',
            'mobile_money' => 'Mobile Money',
            'online' => 'Online Payment',
            'cheque' => 'Cheque',
        ];
    }

    /**
     * Get available payment gateways.
     */
    public static function getPaymentGateways(): array
    {
        return [
            'stripe' => 'Stripe',
            'paypal' => 'PayPal',
            'flutterwave' => 'Flutterwave',
            'paystack' => 'Paystack',
            'razorpay' => 'Razorpay',
            'square' => 'Square',
        ];
    }

    /**
     * Create a payment receipt for this transaction.
     */
    public function createReceipt(): PaymentReceipt
    {
        if ($this->paymentReceipt) {
            return $this->paymentReceipt;
        }

        $receipt = new PaymentReceipt();
        $receipt->payment_transaction_id = $this->id;
        $receipt->receipt_number = PaymentReceipt::generateReceiptNumber();
        $receipt->receipt_data = $this->buildReceiptData();
        $receipt->issued_by = auth()->id();
        $receipt->issued_at = now();
        $receipt->status = 'issued';
        $receipt->save();

        return $receipt;
    }

    /**
     * Build receipt data for this transaction.
     */
    protected function buildReceiptData(): array
    {
        $feePayment = $this->feePayment;
        $student = $feePayment->student;
        $school = $student->school;

        return [
            'school' => [
                'name' => $school->name,
                'address' => $school->address,
                'phone' => $school->phone,
                'email' => $school->email,
            ],
            'student' => [
                'name' => $student->full_name,
                'admission_number' => $student->admission_number,
                'class' => $student->currentClass->name ?? 'N/A',
            ],
            'payment' => [
                'reference' => $feePayment->payment_reference,
                'amount' => $this->amount,
                'method' => $this->payment_method_label,
                'gateway' => $this->payment_gateway,
                'transaction_id' => $this->transaction_reference,
                'date' => $this->completed_at,
            ],
            'fee' => [
                'type' => $feePayment->feeAssignment->feeStructure->feeType->name ?? 'N/A',
                'term' => $feePayment->academicTerm->name ?? 'N/A',
                'description' => $feePayment->payment_description,
            ],
        ];
    }
} 