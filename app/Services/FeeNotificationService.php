<?php

namespace App\Services;

use App\Models\FeePayment;
use App\Models\Student;
use App\Models\AcademicTerm;
use App\Services\NotificationService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FeeNotificationService
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Send fee reminder notifications.
     */
    public function sendFeeReminders(AcademicTerm $term = null): array
    {
        $query = FeePayment::remindersDue()
            ->with(['student', 'academicTerm', 'feeAssignment.feeStructure.feeType']);

        if ($term) {
            $query->where('academic_term_id', $term->id);
        }

        $overduePayments = $query->get();
        
        $results = [
            'total_processed' => 0,
            'successful_notifications' => 0,
            'failed_notifications' => 0,
            'students_notified' => [],
            'errors' => [],
        ];

        foreach ($overduePayments as $payment) {
            $results['total_processed']++;
            
            try {
                $this->sendIndividualReminder($payment);
                $payment->recordReminderSent();
                
                $results['successful_notifications']++;
                $results['students_notified'][] = $payment->student_id;
            } catch (\Exception $e) {
                $results['failed_notifications']++;
                $results['errors'][] = [
                    'student_id' => $payment->student_id,
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ];
                
                Log::error('Fee reminder notification failed', [
                    'payment_id' => $payment->id,
                    'student_id' => $payment->student_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $results;
    }

    /**
     * Send individual fee reminder.
     */
    protected function sendIndividualReminder(FeePayment $payment): void
    {
        $student = $payment->student;
        $feeType = $payment->fee_type_name;
        $daysOverdue = $payment->days_overdue;
        
        $title = "Fee Payment Reminder - {$feeType}";
        $message = $this->buildReminderMessage($payment, $daysOverdue);
        
        $notificationData = [
            'type' => 'fee_reminder',
            'title' => $title,
            'message' => $message,
            'fee_payment_id' => $payment->id,
            'amount_due' => $payment->balance,
            'due_date' => $payment->due_date->format('Y-m-d'),
            'days_overdue' => $daysOverdue,
            'payment_url' => route('payments.show', $payment->id),
        ];

        // Send to student
        if ($student->email) {
            $this->notificationService->sendNotification(
                $student->user_id,
                $title,
                $message,
                'fee_reminder',
                $notificationData
            );
        }

        // Send to parent if available
        if ($student->parent_email) {
            $parentTitle = "Fee Payment Reminder for {$student->full_name} - {$feeType}";
            $parentMessage = $this->buildParentReminderMessage($payment, $daysOverdue);
            
            // Assuming parent has a user account
            if ($student->parent_user_id) {
                $this->notificationService->sendNotification(
                    $student->parent_user_id,
                    $parentTitle,
                    $parentMessage,
                    'fee_reminder',
                    $notificationData
                );
            }
        }

        // Send SMS if phone number is available
        if ($student->phone || $student->parent_phone) {
            $smsMessage = $this->buildSmsReminderMessage($payment, $daysOverdue);
            $phoneNumber = $student->phone ?: $student->parent_phone;
            
            $this->notificationService->sendSms($phoneNumber, $smsMessage);
        }
    }

    /**
     * Build reminder message for student.
     */
    protected function buildReminderMessage(FeePayment $payment, int $daysOverdue): string
    {
        $feeType = $payment->fee_type_name;
        $amount = number_format($payment->balance, 2);
        $dueDate = $payment->due_date->format('M d, Y');
        
        if ($daysOverdue > 0) {
            return "Your {$feeType} payment of \${amount} was due on {$dueDate} and is now {$daysOverdue} days overdue. " .
                   "Please make payment as soon as possible to avoid additional late fees. " .
                   "You can pay online through the student portal.";
        } else {
            $daysUntilDue = $payment->due_date->diffInDays(now());
            return "Reminder: Your {$feeType} payment of \${amount} is due on {$dueDate} ({$daysUntilDue} days from now). " .
                   "Please ensure payment is made before the due date to avoid late fees.";
        }
    }

    /**
     * Build reminder message for parent.
     */
    protected function buildParentReminderMessage(FeePayment $payment, int $daysOverdue): string
    {
        $studentName = $payment->student->full_name;
        $feeType = $payment->fee_type_name;
        $amount = number_format($payment->balance, 2);
        $dueDate = $payment->due_date->format('M d, Y');
        
        if ($daysOverdue > 0) {
            return "The {$feeType} payment of \${amount} for {$studentName} was due on {$dueDate} and is now {$daysOverdue} days overdue. " .
                   "Please arrange payment as soon as possible to avoid additional late fees and ensure continued access to academic services.";
        } else {
            $daysUntilDue = $payment->due_date->diffInDays(now());
            return "Reminder: The {$feeType} payment of \${amount} for {$studentName} is due on {$dueDate} ({$daysUntilDue} days from now). " .
                   "Please ensure payment is made before the due date.";
        }
    }

    /**
     * Build SMS reminder message.
     */
    protected function buildSmsReminderMessage(FeePayment $payment, int $daysOverdue): string
    {
        $feeType = $payment->fee_type_name;
        $amount = number_format($payment->balance, 2);
        
        if ($daysOverdue > 0) {
            return "Fee Reminder: {$feeType} payment of \${amount} is {$daysOverdue} days overdue. Please pay now to avoid late fees.";
        } else {
            return "Fee Reminder: {$feeType} payment of \${amount} is due soon. Please make payment to avoid late fees.";
        }
    }

    /**
     * Send due date approaching notifications.
     */
    public function sendDueDateApproachingNotifications(int $daysBefore = 7): array
    {
        $dueDate = Carbon::now()->addDays($daysBefore);
        
        $upcomingPayments = FeePayment::with(['student', 'academicTerm', 'feeAssignment.feeStructure.feeType'])
            ->where('status', '!=', 'paid')
            ->where('balance', '>', 0)
            ->whereDate('due_date', $dueDate)
            ->get();

        $results = [
            'total_processed' => 0,
            'successful_notifications' => 0,
            'failed_notifications' => 0,
            'errors' => [],
        ];

        foreach ($upcomingPayments as $payment) {
            $results['total_processed']++;
            
            try {
                $this->sendDueDateApproachingNotification($payment, $daysBefore);
                $results['successful_notifications']++;
            } catch (\Exception $e) {
                $results['failed_notifications']++;
                $results['errors'][] = [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Send due date approaching notification.
     */
    protected function sendDueDateApproachingNotification(FeePayment $payment, int $daysBefore): void
    {
        $student = $payment->student;
        $feeType = $payment->fee_type_name;
        $amount = number_format($payment->balance, 2);
        $dueDate = $payment->due_date->format('M d, Y');
        
        $title = "Fee Payment Due Soon - {$feeType}";
        $message = "Your {$feeType} payment of \${amount} is due on {$dueDate} ({$daysBefore} days from now). " .
                  "Please make payment before the due date to avoid late fees.";
        
        $notificationData = [
            'type' => 'fee_due_soon',
            'title' => $title,
            'message' => $message,
            'fee_payment_id' => $payment->id,
            'amount_due' => $payment->balance,
            'due_date' => $payment->due_date->format('Y-m-d'),
            'days_until_due' => $daysBefore,
            'payment_url' => route('payments.show', $payment->id),
        ];

        // Send notification to student
        if ($student->user_id) {
            $this->notificationService->sendNotification(
                $student->user_id,
                $title,
                $message,
                'fee_due_soon',
                $notificationData
            );
        }
    }

    /**
     * Send payment confirmation notification.
     */
    public function sendPaymentConfirmation(FeePayment $payment, float $amountPaid): void
    {
        $student = $payment->student;
        $feeType = $payment->fee_type_name;
        $amount = number_format($amountPaid, 2);
        $balance = number_format($payment->balance, 2);
        
        $title = "Payment Received - {$feeType}";
        
        if ($payment->isFullyPaid()) {
            $message = "Thank you! Your {$feeType} payment of \${amount} has been received and your fee is now fully paid.";
        } else {
            $message = "Thank you! Your {$feeType} payment of \${amount} has been received. " .
                      "Remaining balance: \${balance}.";
        }
        
        $notificationData = [
            'type' => 'payment_confirmation',
            'title' => $title,
            'message' => $message,
            'fee_payment_id' => $payment->id,
            'amount_paid' => $amountPaid,
            'remaining_balance' => $payment->balance,
            'is_fully_paid' => $payment->isFullyPaid(),
        ];

        // Send to student
        if ($student->user_id) {
            $this->notificationService->sendNotification(
                $student->user_id,
                $title,
                $message,
                'payment_confirmation',
                $notificationData
            );
        }

        // Send to parent if available
        if ($student->parent_user_id) {
            $parentMessage = "Payment received for {$student->full_name}: {$feeType} payment of \${amount} has been processed.";
            
            $this->notificationService->sendNotification(
                $student->parent_user_id,
                $title,
                $parentMessage,
                'payment_confirmation',
                $notificationData
            );
        }
    }

    /**
     * Send fee waiver notification.
     */
    public function sendFeeWaiverNotification(FeePayment $payment, float $waiverAmount, string $reason): void
    {
        $student = $payment->student;
        $feeType = $payment->fee_type_name;
        $amount = number_format($waiverAmount, 2);
        
        $title = "Fee Waiver Applied - {$feeType}";
        $message = "A waiver of \${amount} has been applied to your {$feeType} fee. Reason: {$reason}";
        
        $notificationData = [
            'type' => 'fee_waiver',
            'title' => $title,
            'message' => $message,
            'fee_payment_id' => $payment->id,
            'waiver_amount' => $waiverAmount,
            'reason' => $reason,
        ];

        // Send to student
        if ($student->user_id) {
            $this->notificationService->sendNotification(
                $student->user_id,
                $title,
                $message,
                'fee_waiver',
                $notificationData
            );
        }
    }

    /**
     * Send late fee applied notification.
     */
    public function sendLateFeeNotification(FeePayment $payment, float $lateFeeAmount): void
    {
        $student = $payment->student;
        $feeType = $payment->fee_type_name;
        $amount = number_format($lateFeeAmount, 2);
        $daysOverdue = $payment->days_overdue;
        
        $title = "Late Fee Applied - {$feeType}";
        $message = "A late fee of \${amount} has been applied to your {$feeType} payment " .
                  "(payment is {$daysOverdue} days overdue). Please make payment as soon as possible.";
        
        $notificationData = [
            'type' => 'late_fee_applied',
            'title' => $title,
            'message' => $message,
            'fee_payment_id' => $payment->id,
            'late_fee_amount' => $lateFeeAmount,
            'days_overdue' => $daysOverdue,
            'payment_url' => route('payments.show', $payment->id),
        ];

        // Send to student
        if ($student->user_id) {
            $this->notificationService->sendNotification(
                $student->user_id,
                $title,
                $message,
                'late_fee_applied',
                $notificationData
            );
        }
    }

    /**
     * Send bulk fee assignment notification.
     */
    public function sendBulkFeeAssignmentNotification(Collection $students, string $feeTypeName, float $amount): array
    {
        $results = [
            'total_processed' => 0,
            'successful_notifications' => 0,
            'failed_notifications' => 0,
            'errors' => [],
        ];

        $title = "New Fee Assigned - {$feeTypeName}";
        $formattedAmount = number_format($amount, 2);
        $message = "A new {$feeTypeName} fee of \${formattedAmount} has been assigned to your account. " .
                  "Please check your fee schedule for payment details.";

        foreach ($students as $student) {
            $results['total_processed']++;
            
            try {
                if ($student->user_id) {
                    $this->notificationService->sendNotification(
                        $student->user_id,
                        $title,
                        $message,
                        'fee_assigned',
                        [
                            'type' => 'fee_assigned',
                            'fee_type' => $feeTypeName,
                            'amount' => $amount,
                        ]
                    );
                }
                
                $results['successful_notifications']++;
            } catch (\Exception $e) {
                $results['failed_notifications']++;
                $results['errors'][] = [
                    'student_id' => $student->id,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Get notification statistics.
     */
    public function getNotificationStatistics(AcademicTerm $term = null): array
    {
        $query = FeePayment::query();
        
        if ($term) {
            $query->where('academic_term_id', $term->id);
        }

        $payments = $query->get();

        return [
            'total_payments' => $payments->count(),
            'payments_with_reminders' => $payments->where('reminder_count', '>', 0)->count(),
            'total_reminders_sent' => $payments->sum('reminder_count'),
            'overdue_payments' => $payments->filter->isOverdue()->count(),
            'payments_needing_reminders' => $payments->filter->isReminderDue()->count(),
            'average_reminders_per_payment' => $payments->avg('reminder_count'),
        ];
    }
} 