<?php

namespace App\Notifications;

use App\Models\FeePayment;
use App\Models\Student;

class FeePaymentNotification extends BaseNotification
{
    private $feePayment;
    private $student;
    private $type; // 'due', 'overdue', 'paid', 'reminder'

    public function __construct(FeePayment $feePayment, Student $student, string $type = 'due')
    {
        $this->feePayment = $feePayment;
        $this->student = $student;
        $this->type = $type;
        
        // Set priority based on type
        $this->priority = match($type) {
            'overdue' => 'high',
            'due' => 'medium',
            'paid' => 'low',
            'reminder' => 'medium',
            default => 'medium'
        };
    }

    protected function getTitle()
    {
        return match($this->type) {
            'due' => 'Fee Payment Due',
            'overdue' => 'Fee Payment Overdue',
            'paid' => 'Fee Payment Received',
            'reminder' => 'Fee Payment Reminder',
            default => 'Fee Payment Update'
        };
    }

    protected function getMessage()
    {
        $studentName = $this->student->first_name . ' ' . $this->student->last_name;
        $amount = number_format($this->feePayment->amount, 2);
        
        return match($this->type) {
            'due' => "Fee payment of ${amount} is due for {$studentName}. Due date: {$this->feePayment->due_date->format('F j, Y')}",
            'overdue' => "Fee payment of ${amount} for {$studentName} is overdue. Please make payment as soon as possible.",
            'paid' => "Fee payment of ${amount} for {$studentName} has been received. Thank you for your payment.",
            'reminder' => "Reminder: Fee payment of ${amount} for {$studentName} is due in 3 days.",
            default => "Fee payment update for {$studentName}"
        };
    }

    protected function getSubject()
    {
        return $this->getTitle() . ' - ' . $this->student->first_name . ' ' . $this->student->last_name;
    }

    protected function getSmsMessage()
    {
        $studentName = $this->student->first_name . ' ' . $this->student->last_name;
        $amount = number_format($this->feePayment->amount, 2);
        
        return match($this->type) {
            'due' => "Fee payment ${amount} due for {$studentName}. Due: {$this->feePayment->due_date->format('M j')}",
            'overdue' => "Fee payment ${amount} for {$studentName} is overdue. Please pay ASAP.",
            'paid' => "Fee payment ${amount} received for {$studentName}. Thank you!",
            'reminder' => "Reminder: Fee ${amount} for {$studentName} due in 3 days.",
            default => "Fee update for {$studentName}"
        };
    }

    protected function getNotificationType()
    {
        return 'fee_payment';
    }

    protected function getActionUrl()
    {
        return route('student.fees', $this->student->id);
    }

    protected function getActionText()
    {
        return match($this->type) {
            'due', 'overdue', 'reminder' => 'Pay Now',
            'paid' => 'View Receipt',
            default => 'View Details'
        };
    }

    protected function getIcon()
    {
        return match($this->type) {
            'due' => 'dollar-sign',
            'overdue' => 'exclamation-triangle',
            'paid' => 'check-circle',
            'reminder' => 'clock',
            default => 'money-bill'
        };
    }
} 