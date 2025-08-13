<?php

namespace App\Console\Commands;

use App\Models\CalendarNotification;
use App\Services\EnhancedNotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'notifications:send-scheduled {--type=all : Type of notifications to send (all, calendar, fees, digest)}';

    /**
     * The console command description.
     */
    protected $description = 'Send scheduled notifications including calendar events, fee reminders, and daily digests';

    /**
     * Enhanced notification service instance.
     */
    protected $notificationService;

    /**
     * Create a new command instance.
     */
    public function __construct(EnhancedNotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        
        $this->info("Starting scheduled notifications processing for type: {$type}");
        
        try {
            switch ($type) {
                case 'calendar':
                    $this->sendCalendarNotifications();
                    break;
                case 'fees':
                    $this->sendFeeReminders();
                    break;
                case 'digest':
                    $this->sendDailyDigests();
                    break;
                case 'all':
                default:
                    $this->sendCalendarNotifications();
                    $this->sendFeeReminders();
                    $this->sendDailyDigests();
                    break;
            }
            
            $this->info("Scheduled notifications processing completed successfully");
            
        } catch (\Exception $e) {
            $this->error("Error processing scheduled notifications: " . $e->getMessage());
            Log::error("Scheduled notifications error", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
        
        return 0;
    }

    /**
     * Send calendar-based notifications.
     */
    private function sendCalendarNotifications()
    {
        $this->info("Processing calendar notifications...");
        
        $notifications = CalendarNotification::readyToSend()
            ->with(['user', 'notifiable'])
            ->get();
        
        $sentCount = 0;
        $failedCount = 0;
        
        foreach ($notifications as $notification) {
            try {
                $this->sendCalendarNotification($notification);
                $notification->markAsSent();
                $sentCount++;
                
                if ($sentCount % 10 == 0) {
                    $this->info("Sent {$sentCount} calendar notifications...");
                }
                
            } catch (\Exception $e) {
                $notification->markAsFailed($e->getMessage());
                $failedCount++;
                
                Log::error("Failed to send calendar notification", [
                    'notification_id' => $notification->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        $this->info("Calendar notifications: {$sentCount} sent, {$failedCount} failed");
    }

    /**
     * Send a specific calendar notification.
     */
    private function sendCalendarNotification(CalendarNotification $notification)
    {
        $notifiable = $notification->notifiable;
        $user = $notification->user;
        
        if (!$notifiable || !$user) {
            throw new \Exception("Missing notifiable or user for notification {$notification->id}");
        }
        
        switch ($notification->notifiable_type) {
            case 'academic_event':
                $this->notificationService->sendAcademicEventNotifications(
                    $notifiable,
                    $notification->notification_type
                );
                break;
                
            case 'examination_schedule':
                $this->notificationService->sendAcademicEventNotifications(
                    $notifiable,
                    $notification->notification_type
                );
                break;
                
            default:
                throw new \Exception("Unknown notifiable type: {$notification->notifiable_type}");
        }
    }

    /**
     * Send fee payment reminders.
     */
    private function sendFeeReminders()
    {
        $this->info("Processing fee payment reminders...");
        
        $this->notificationService->sendFeePaymentReminders();
        
        $this->info("Fee payment reminders processed");
    }

    /**
     * Send daily digest notifications.
     */
    private function sendDailyDigests()
    {
        $this->info("Processing daily digest notifications...");
        
        $this->notificationService->sendDailyDigests();
        
        $this->info("Daily digest notifications processed");
    }
} 