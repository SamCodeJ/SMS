<?php

namespace App\Services;

use App\Models\User;
use App\Models\Student;
use App\Models\FeePayment;
use App\Models\Grade;
use App\Models\Message;
use App\Models\Communication;
use App\Models\AcademicEvent;
use App\Models\ExaminationSchedule;
use App\Models\NotificationSetting;
use App\Models\ReportCard;
use App\Notifications\FeePaymentNotification;
use App\Notifications\GradeNotification;
use App\Notifications\MessageNotification;
use App\Notifications\AcademicEventNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;

class EnhancedNotificationService
{
    /**
     * Send fee payment notifications.
     */
    public function sendFeePaymentNotifications(FeePayment $feePayment, Student $student, string $type = 'due')
    {
        $recipients = $this->getFeePaymentRecipients($student);
        
        foreach ($recipients as $recipient) {
            $notification = new FeePaymentNotification($feePayment, $student, $type);
            $notification->setGroupId('fee_payment_' . $feePayment->id);
            
            $recipient->notify($notification);
        }
        
        Log::info("Fee payment notifications sent", [
            'fee_payment_id' => $feePayment->id,
            'student_id' => $student->id,
            'type' => $type,
            'recipients_count' => count($recipients)
        ]);
    }

    /**
     * Send grade notifications.
     */
    public function sendGradeNotifications(Grade $grade, string $type = 'new_grade')
    {
        $student = $grade->student;
        $subject = $grade->subject;
        $recipients = $this->getGradeRecipients($student);
        
        foreach ($recipients as $recipient) {
            $notification = new GradeNotification($grade, $student, $subject, $type);
            $notification->setGroupId('grade_' . $grade->id);
            
            $recipient->notify($notification);
        }
        
        Log::info("Grade notifications sent", [
            'grade_id' => $grade->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'type' => $type,
            'recipients_count' => count($recipients)
        ]);
    }

    /**
     * Send message notifications.
     */
    public function sendMessageNotifications(Message $message, string $type = 'new_message')
    {
        $conversation = $message->conversation;
        $sender = $message->sender;
        
        // Get all participants except the sender
        $participantIds = array_filter($conversation->participants, fn($id) => $id !== $message->sender_id);
        
        foreach ($participantIds as $participantId) {
            $participant = User::find($participantId);
            if (!$participant) continue;

            $settings = NotificationSetting::getForUser($participantId);
            
            // Check if sender is blocked
            if ($settings->isUserBlocked($message->sender_id)) {
                continue;
            }

            $notification = new MessageNotification($message, $type);
            $notification->setGroupId('conversation_' . $conversation->id);
            
            $participant->notify($notification);
        }
        
        Log::info("Message notifications sent", [
            'message_id' => $message->id,
            'conversation_id' => $conversation->id,
            'type' => $type,
            'participants_count' => count($participantIds)
        ]);
    }

    /**
     * Send communication notifications.
     */
    public function sendCommunicationNotifications(Communication $communication, string $type = 'announcement')
    {
        $targetUsers = $this->getTargetUsers($communication);

        foreach ($targetUsers as $user) {
            $notification = new MessageNotification($communication, $type);
            $notification->setGroupId('communication_' . $communication->id);
            
            $user->notify($notification);
        }

        // Update delivery status
        $deliveryStatus = $communication->delivery_status ?? [];
        $deliveryStatus['notifications_sent_at'] = now()->toISOString();
        $deliveryStatus['total_recipients'] = $targetUsers->count();
        $communication->update(['delivery_status' => $deliveryStatus]);
        
        Log::info("Communication notifications sent", [
            'communication_id' => $communication->id,
            'type' => $type,
            'recipients_count' => $targetUsers->count()
        ]);
    }

    /**
     * Send academic event notifications.
     */
    public function sendAcademicEventNotifications($event, string $type = 'event_reminder')
    {
        $recipients = $this->getAcademicEventRecipients($event);
        
        foreach ($recipients as $recipient) {
            $notification = new AcademicEventNotification($event, $type);
            
            if ($event instanceof AcademicEvent) {
                $notification->setGroupId('academic_event_' . $event->id);
            } elseif ($event instanceof ExaminationSchedule) {
                $notification->setGroupId('examination_' . $event->id);
            }
            
            $recipient->notify($notification);
        }
        
        Log::info("Academic event notifications sent", [
            'event_type' => get_class($event),
            'event_id' => $event->id,
            'notification_type' => $type,
            'recipients_count' => count($recipients)
        ]);
    }

    /**
     * Send automated fee payment reminders.
     */
    public function sendFeePaymentReminders()
    {
        $dueSoonPayments = FeePayment::with(['student'])
            ->where('status', 'pending')
            ->where('due_date', '>=', now())
            ->where('due_date', '<=', now()->addDays(3))
            ->get();

        foreach ($dueSoonPayments as $payment) {
            $this->sendFeePaymentNotifications($payment, $payment->student, 'reminder');
        }

        $overduePayments = FeePayment::with(['student'])
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->get();

        foreach ($overduePayments as $payment) {
            $this->sendFeePaymentNotifications($payment, $payment->student, 'overdue');
        }
        
        Log::info("Fee payment reminders sent", [
            'due_soon_count' => $dueSoonPayments->count(),
            'overdue_count' => $overduePayments->count()
        ]);
    }

    /**
     * Send report card notifications.
     */
    public function sendReportCardNotifications(ReportCard $reportCard)
    {
        $student = $reportCard->student;
        $recipients = $this->getGradeRecipients($student);
        
        foreach ($recipients as $recipient) {
            // Create a fake grade for the notification (report card doesn't have a specific grade)
            $grade = new Grade(['grade' => 'Report Card Ready']);
            $subject = $reportCard->subject ?? new \App\Models\Subject(['name' => 'All Subjects']);
            
            $notification = new GradeNotification($grade, $student, $subject, 'report_card_ready');
            $notification->setGroupId('report_card_' . $reportCard->id);
            
            $recipient->notify($notification);
        }
        
        Log::info("Report card notifications sent", [
            'report_card_id' => $reportCard->id,
            'student_id' => $student->id,
            'recipients_count' => count($recipients)
        ]);
    }

    /**
     * Send daily digest notifications.
     */
    public function sendDailyDigests()
    {
        $users = User::with(['notificationSettings'])
            ->whereHas('notificationSettings', function ($query) {
                $query->where('email_digest', true);
            })
            ->get();

        foreach ($users as $user) {
            $unreadNotifications = $user->unreadNotifications()
                ->where('created_at', '>=', now()->subDay())
                ->orderBy('created_at', 'desc')
                ->get();

            if ($unreadNotifications->isNotEmpty()) {
                $this->sendDigestNotification($user, $unreadNotifications);
            }
        }
        
        Log::info("Daily digest notifications sent", [
            'users_count' => $users->count()
        ]);
    }

    /**
     * Get fee payment notification recipients.
     */
    private function getFeePaymentRecipients(Student $student)
    {
        $recipients = [];
        
        // Add student's user account
        if ($student->user) {
            $recipients[] = $student->user;
        }
        
        // Add parent users
        $parents = $student->parents()->with('user')->get();
        foreach ($parents as $parent) {
            if ($parent->user) {
                $recipients[] = $parent->user;
            }
        }
        
        return $recipients;
    }

    /**
     * Get grade notification recipients.
     */
    private function getGradeRecipients(Student $student)
    {
        $recipients = [];
        
        // Add student's user account
        if ($student->user) {
            $recipients[] = $student->user;
        }
        
        // Add parent users
        $parents = $student->parents()->with('user')->get();
        foreach ($parents as $parent) {
            if ($parent->user) {
                $recipients[] = $parent->user;
            }
        }
        
        return $recipients;
    }

    /**
     * Get academic event notification recipients.
     */
    private function getAcademicEventRecipients($event)
    {
        $recipients = collect();
        
        if ($event instanceof AcademicEvent) {
            // Get recipients based on target roles and classes
            if (!empty($event->target_roles)) {
                foreach ($event->target_roles as $role) {
                    $users = User::whereHas('roles', function($q) use ($role) {
                        $q->where('name', $role);
                    })->get();
                    $recipients = $recipients->merge($users);
                }
            }
            
            if (!empty($event->target_classes)) {
                foreach ($event->target_classes as $classId) {
                    // Students in the class
                    $students = Student::where('class_id', $classId)->with('user')->get()->pluck('user');
                    $recipients = $recipients->merge($students);
                    
                    // Parents of students in the class
                    $parents = \App\Models\StudentParent::whereHas('children', function($q) use ($classId) {
                        $q->where('class_id', $classId);
                    })->with('user')->get()->pluck('user');
                    $recipients = $recipients->merge($parents);
                }
            }
        } elseif ($event instanceof ExaminationSchedule) {
            // Get students and invigilators
            if (!empty($event->student_list)) {
                $students = Student::whereIn('id', $event->student_list)->with('user')->get();
                foreach ($students as $student) {
                    if ($student->user) {
                        $recipients->push($student->user);
                    }
                    // Add parents
                    $parents = $student->parents()->with('user')->get();
                    foreach ($parents as $parent) {
                        if ($parent->user) {
                            $recipients->push($parent->user);
                        }
                    }
                }
            }
            
            if (!empty($event->invigilators)) {
                $invigilators = \App\Models\Teacher::whereIn('id', $event->invigilators)->with('user')->get();
                foreach ($invigilators as $invigilator) {
                    if ($invigilator->user) {
                        $recipients->push($invigilator->user);
                    }
                }
            }
        }
        
        return $recipients->unique('id')->values()->toArray();
    }

    /**
     * Get target users for a communication.
     */
    private function getTargetUsers(Communication $communication)
    {
        $query = User::where('school_id', $communication->school_id);

        // Filter by specific users
        if ($communication->target_users) {
            return $query->whereIn('id', $communication->target_users)->get();
        }

        // Filter by target audience
        switch ($communication->target_audience) {
            case 'all_students':
                return $query->whereHas('roles', function ($q) {
                    $q->where('name', 'student');
                })->get();
                
            case 'all_teachers':
                return $query->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['subject_teacher', 'class_teacher']);
                })->get();
                
            case 'all_parents':
                return $query->whereHas('roles', function ($q) {
                    $q->where('name', 'parent');
                })->get();
                
            case 'specific_class':
                if ($communication->target_classes) {
                    return $query->whereHas('student', function ($q) use ($communication) {
                        $q->whereIn('class_id', $communication->target_classes);
                    })->orWhereHas('roles', function ($q) {
                        $q->where('name', 'parent');
                    })->whereHas('children', function ($q) use ($communication) {
                        $q->whereIn('class_id', $communication->target_classes);
                    })->get();
                }
                break;
                
            default:
                return $query->get();
        }

        return collect();
    }

    /**
     * Send digest notification.
     */
    private function sendDigestNotification(User $user, $notifications)
    {
        // This would create a digest notification
        // For now, just log it
        Log::info("Digest notification would be sent", [
            'user_id' => $user->id,
            'notifications_count' => $notifications->count()
        ]);
    }

    /**
     * Mark notifications as read for a user.
     */
    public function markAsRead(User $user, array $notificationIds = [])
    {
        $query = $user->unreadNotifications();
        
        if (!empty($notificationIds)) {
            $query->whereIn('id', $notificationIds);
        }
        
        $query->update(['read_at' => now()]);
        
        Log::info("Notifications marked as read", [
            'user_id' => $user->id,
            'notification_ids' => $notificationIds ?: 'all'
        ]);
    }

    /**
     * Get notification statistics for a user.
     */
    public function getNotificationStats(User $user)
    {
        return [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'today' => $user->notifications()->whereDate('created_at', today())->count(),
            'this_week' => $user->notifications()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'by_type' => $user->notifications()
                ->select('type', DB::raw('count(*) as count'))
                ->groupBy('type')
                ->get()
                ->pluck('count', 'type')
                ->toArray()
        ];
    }
} 