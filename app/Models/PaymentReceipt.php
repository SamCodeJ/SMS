<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PaymentReceipt extends Model
{
    protected $fillable = [
        'payment_transaction_id',
        'receipt_number',
        'receipt_data',
        'file_path',
        'status',
        'issued_at',
        'issued_by',
    ];

    protected $casts = [
        'receipt_data' => 'array',
        'issued_at' => 'datetime',
    ];

    /**
     * Get the payment transaction that owns this receipt.
     */
    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class);
    }

    /**
     * Get the user who issued this receipt.
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Scope to filter issued receipts.
     */
    public function scopeIssued(Builder $query): Builder
    {
        return $query->where('status', 'issued');
    }

    /**
     * Scope to filter draft receipts.
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope to filter cancelled receipts.
     */
    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeByDateRange(Builder $query, Carbon $startDate, Carbon $endDate): Builder
    {
        return $query->whereBetween('issued_at', [$startDate, $endDate]);
    }

    /**
     * Check if the receipt is issued.
     */
    public function isIssued(): bool
    {
        return $this->status === 'issued';
    }

    /**
     * Check if the receipt is draft.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if the receipt is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'issued' => 'Issued',
            'cancelled' => 'Cancelled',
            default => 'Unknown',
        };
    }

    /**
     * Get the file URL.
     */
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        return Storage::url($this->file_path);
    }

    /**
     * Check if the receipt has a file.
     */
    public function hasFile(): bool
    {
        return $this->file_path && Storage::exists($this->file_path);
    }

    /**
     * Generate a unique receipt number.
     */
    public static function generateReceiptNumber(): string
    {
        $prefix = 'RCP';
        $year = now()->year;
        $month = now()->format('m');
        $sequence = str_pad(self::count() + 1, 6, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$year}{$month}-{$sequence}";
    }

    /**
     * Issue this receipt.
     */
    public function issue(): void
    {
        $this->status = 'issued';
        $this->issued_at = now();
        $this->save();
    }

    /**
     * Cancel this receipt.
     */
    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }

    /**
     * Generate PDF receipt.
     */
    public function generatePdf(): string
    {
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('receipts.pdf', [
            'receipt' => $this,
            'data' => $this->receipt_data,
        ]);

        $fileName = "receipt-{$this->receipt_number}.pdf";
        $filePath = "receipts/{$fileName}";
        
        Storage::put($filePath, $pdf->output());
        
        $this->file_path = $filePath;
        $this->save();

        return $filePath;
    }

    /**
     * Get the receipt data with formatted values.
     */
    public function getFormattedReceiptDataAttribute(): array
    {
        $data = $this->receipt_data;

        // Format currency values
        if (isset($data['payment']['amount'])) {
            $data['payment']['amount_formatted'] = number_format($data['payment']['amount'], 2);
        }

        // Format dates
        if (isset($data['payment']['date'])) {
            $data['payment']['date_formatted'] = Carbon::parse($data['payment']['date'])->format('M d, Y g:i A');
        }

        return $data;
    }

    /**
     * Get the student from the payment transaction.
     */
    public function getStudentAttribute()
    {
        return $this->paymentTransaction->feePayment->student;
    }

    /**
     * Get the fee payment from the payment transaction.
     */
    public function getFeePaymentAttribute()
    {
        return $this->paymentTransaction->feePayment;
    }

    /**
     * Get the school from the payment transaction.
     */
    public function getSchoolAttribute()
    {
        return $this->student->school;
    }

    /**
     * Send receipt via email.
     */
    public function sendViaEmail(string $email = null): void
    {
        $email = $email ?? $this->student->email ?? $this->student->parent_email;
        
        if (!$email) {
            throw new \Exception('No email address available to send receipt');
        }

        // Implementation would depend on your mail system
        // Mail::to($email)->send(new PaymentReceiptMail($this));
    }

    /**
     * Send receipt via SMS.
     */
    public function sendViaSms(string $phone = null): void
    {
        $phone = $phone ?? $this->student->phone ?? $this->student->parent_phone;
        
        if (!$phone) {
            throw new \Exception('No phone number available to send receipt');
        }

        // Implementation would depend on your SMS system
        // SMS::to($phone)->send("Payment receipt #{$this->receipt_number} is available. Download: {$this->file_url}");
    }

    /**
     * Get receipt summary for notifications.
     */
    public function getSummaryAttribute(): array
    {
        $data = $this->receipt_data;
        
        return [
            'receipt_number' => $this->receipt_number,
            'student_name' => $data['student']['name'] ?? 'N/A',
            'amount' => $data['payment']['amount'] ?? 0,
            'fee_type' => $data['fee']['type'] ?? 'N/A',
            'payment_method' => $data['payment']['method'] ?? 'N/A',
            'date' => $this->issued_at,
        ];
    }
} 