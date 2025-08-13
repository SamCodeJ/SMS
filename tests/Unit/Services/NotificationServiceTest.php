<?php

namespace Tests\Unit\Services;

use App\Services\NotificationService;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\School;
use App\Models\NotificationSetting;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private NotificationService $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notificationService = new NotificationService();
        
        // Fake mail and queue for testing
        Mail::fake();
        Queue::fake();
    }

    public function test_can_send_email_notification(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        $subject = 'Test Subject';
        $message = 'Test message content';

        $result = $this->notificationService->sendEmailNotification($user, $subject, $message);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\GeneralNotification::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    public function test_can_send_sms_notification(): void
    {
        $user = User::factory()->create(['phone' => '1234567890']);
        $message = 'Test SMS message';

        $result = $this->notificationService->sendSmsNotification($user, $message);

        $this->assertTrue($result);
        // Assert SMS was queued
        Queue::assertPushed(\App\Jobs\SendSmsNotification::class);
    }

    public function test_can_send_push_notification(): void
    {
        $user = User::factory()->create();
        $title = 'Test Push Notification';
        $message = 'Test push message';

        $result = $this->notificationService->sendPushNotification($user, $title, $message);

        $this->assertTrue($result);
        Queue::assertPushed(\App\Jobs\SendPushNotification::class);
    }

    public function test_can_send_grade_notification(): void
    {
        $student = Student::factory()->create();
        $grade = \App\Models\Grade::factory()->create(['student_id' => $student->id]);

        $result = $this->notificationService->sendGradeNotification($student, $grade);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\GradeNotification::class);
    }

    public function test_can_send_fee_payment_notification(): void
    {
        $student = Student::factory()->create();
        $payment = \App\Models\FeePayment::factory()->create(['student_id' => $student->id]);

        $result = $this->notificationService->sendFeePaymentNotification($student, $payment);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\FeePaymentNotification::class);
    }

    public function test_can_send_attendance_notification(): void
    {
        $student = Student::factory()->create();
        $attendance = \App\Models\Attendance::factory()->create(['student_id' => $student->id]);

        $result = $this->notificationService->sendAttendanceNotification($student, $attendance);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\AttendanceNotification::class);
    }

    public function test_can_send_bulk_notification(): void
    {
        $users = User::factory()->count(3)->create();
        $subject = 'Bulk Notification';
        $message = 'Bulk message content';

        $result = $this->notificationService->sendBulkNotification($users, $subject, $message);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\GeneralNotification::class, 3);
    }

    public function test_respects_user_notification_preferences(): void
    {
        $user = User::factory()->create(['email_notifications' => false]);
        $subject = 'Test Subject';
        $message = 'Test message';

        $result = $this->notificationService->sendEmailNotification($user, $subject, $message);

        $this->assertFalse($result);
        Mail::assertNothingSent();
    }

    public function test_can_send_notification_to_parents(): void
    {
        $student = Student::factory()->create();
        $parent = User::factory()->create(['role' => 'parent']);
        
        // Create parent-student relationship
        \App\Models\StudentParent::factory()->create([
            'student_id' => $student->id,
            'parent_id' => $parent->id
        ]);

        $subject = 'Student Update';
        $message = 'Your child has a new grade';

        $result = $this->notificationService->sendNotificationToParents($student, $subject, $message);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\GeneralNotification::class);
    }

    public function test_can_send_notification_to_teachers(): void
    {
        $school = School::factory()->create();
        $teachers = Teacher::factory()->count(2)->create(['school_id' => $school->id]);
        $subject = 'School Update';
        $message = 'Important school announcement';

        $result = $this->notificationService->sendNotificationToTeachers($school, $subject, $message);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\GeneralNotification::class, 2);
    }

    public function test_can_send_emergency_notification(): void
    {
        $school = School::factory()->create();
        $users = User::factory()->count(5)->create(['school_id' => $school->id]);
        $message = 'Emergency notification';

        $result = $this->notificationService->sendEmergencyNotification($school, $message);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\EmergencyNotification::class, 5);
        Queue::assertPushed(\App\Jobs\SendSmsNotification::class, 5);
    }

    public function test_can_schedule_notification(): void
    {
        $user = User::factory()->create();
        $subject = 'Scheduled Notification';
        $message = 'Scheduled message';
        $scheduledTime = now()->addHour();

        $result = $this->notificationService->scheduleNotification($user, $subject, $message, $scheduledTime);

        $this->assertTrue($result);
        Queue::assertPushed(\App\Jobs\SendScheduledNotification::class);
    }

    public function test_can_send_reminder_notification(): void
    {
        $student = Student::factory()->create();
        $reminderType = 'fee_payment';
        $reminderDate = now()->addDays(3);

        $result = $this->notificationService->sendReminderNotification($student, $reminderType, $reminderDate);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\ReminderNotification::class);
    }

    public function test_can_send_welcome_notification(): void
    {
        $user = User::factory()->create();

        $result = $this->notificationService->sendWelcomeNotification($user);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\WelcomeNotification::class);
    }

    public function test_can_send_password_reset_notification(): void
    {
        $user = User::factory()->create();
        $token = 'reset_token_123';

        $result = $this->notificationService->sendPasswordResetNotification($user, $token);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\PasswordResetNotification::class);
    }

    public function test_can_send_account_suspension_notification(): void
    {
        $user = User::factory()->create();
        $reason = 'Violation of terms';

        $result = $this->notificationService->sendAccountSuspensionNotification($user, $reason);

        $this->assertTrue($result);
        Mail::assertSent(\App\Mail\AccountSuspensionNotification::class);
    }

    public function test_can_send_two_factor_auth_notification(): void
    {
        $user = User::factory()->create();
        $code = '123456';

        $result = $this->notificationService->sendTwoFactorAuthNotification($user, $code);

        $this->assertTrue($result);
        Queue::assertPushed(\App\Jobs\SendSmsNotification::class);
    }

    public function test_can_create_notification_setting(): void
    {
        $user = User::factory()->create();
        $settings = [
            'email_notifications' => true,
            'sms_notifications' => false,
            'push_notifications' => true,
            'grade_notifications' => true,
            'fee_notifications' => true,
            'attendance_notifications' => false,
        ];

        $result = $this->notificationService->createNotificationSetting($user, $settings);

        $this->assertTrue($result);
        $this->assertDatabaseHas('notification_settings', [
            'user_id' => $user->id,
            'email_notifications' => true,
            'sms_notifications' => false,
        ]);
    }

    public function test_can_update_notification_setting(): void
    {
        $user = User::factory()->create();
        $setting = NotificationSetting::factory()->create(['user_id' => $user->id]);
        
        $updates = [
            'email_notifications' => false,
            'push_notifications' => true,
        ];

        $result = $this->notificationService->updateNotificationSetting($user, $updates);

        $this->assertTrue($result);
        $this->assertDatabaseHas('notification_settings', [
            'user_id' => $user->id,
            'email_notifications' => false,
            'push_notifications' => true,
        ]);
    }

    public function test_can_get_notification_history(): void
    {
        $user = User::factory()->create();
        
        // Create some notifications
        \App\Models\Notification::factory()->count(3)->create(['user_id' => $user->id]);

        $history = $this->notificationService->getNotificationHistory($user);

        $this->assertCount(3, $history);
    }

    public function test_can_mark_notification_as_read(): void
    {
        $user = User::factory()->create();
        $notification = \App\Models\Notification::factory()->create([
            'user_id' => $user->id,
            'read_at' => null
        ]);

        $result = $this->notificationService->markAsRead($notification);

        $this->assertTrue($result);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_can_get_unread_notifications_count(): void
    {
        $user = User::factory()->create();
        
        // Create read and unread notifications
        \App\Models\Notification::factory()->count(2)->create([
            'user_id' => $user->id,
            'read_at' => null
        ]);
        \App\Models\Notification::factory()->create([
            'user_id' => $user->id,
            'read_at' => now()
        ]);

        $count = $this->notificationService->getUnreadNotificationsCount($user);

        $this->assertEquals(2, $count);
    }
} 