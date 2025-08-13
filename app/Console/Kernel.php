<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send scheduled notifications every 15 minutes
        $schedule->command('notifications:send-scheduled calendar')
                 ->everyFifteenMinutes()
                 ->withoutOverlapping()
                 ->runInBackground();

        // Send fee payment reminders daily at 9 AM
        $schedule->command('notifications:send-scheduled fees')
                 ->dailyAt('09:00')
                 ->timezone('UTC');

        // Send automated fee reminders daily at 10 AM
        $schedule->command('fees:send-reminders')
                 ->dailyAt('10:00')
                 ->timezone('UTC');

        // Process late fees daily at 11 PM
        $schedule->command('fees:process-late-fees')
                 ->dailyAt('23:00')
                 ->timezone('UTC');

        // Send daily digest notifications at 8 AM
        $schedule->command('notifications:send-scheduled digest')
                 ->dailyAt('08:00')
                 ->timezone('UTC');

        // Clean up old notifications (delete read notifications older than 30 days)
        $schedule->call(function () {
            DB::table('notifications')
                ->whereNotNull('read_at')
                ->where('read_at', '<', now()->subDays(30))
                ->delete();
        })->daily();

        // Auto-delete notifications based on user preferences
        $schedule->call(function () {
            $users = \App\Models\User::whereHas('notificationSettings', function ($query) {
                $query->where('auto_delete_read', true);
            })->with('notificationSettings')->get();

            foreach ($users as $user) {
                $days = $user->notificationSettings->auto_delete_after_days ?? 30;
                $user->readNotifications()
                     ->where('read_at', '<', now()->subDays($days))
                     ->delete();
            }
        })->daily();

        // Update notification statistics (for analytics)
        $schedule->call(function () {
            Cache::put('notification_stats', [
                'total_sent_today' => DB::table('notifications')
                    ->whereDate('created_at', today())
                    ->count(),
                'total_unread' => DB::table('notifications')
                    ->whereNull('read_at')
                    ->count(),
            ], now()->addHour());
        })->hourly();

        // Database Backup System
        if (config('backup.schedule.enabled')) {
            $frequency = config('backup.schedule.frequency', 'daily');
            $time = config('backup.schedule.time', '02:00');
            
            switch ($frequency) {
                case 'hourly':
                    $schedule->command('backup:database --verify')
                             ->hourly()
                             ->withoutOverlapping()
                             ->timezone('UTC');
                    break;
                case 'weekly':
                    $schedule->command('backup:database --verify')
                             ->weeklyOn(1, $time) // Monday
                             ->withoutOverlapping()
                             ->timezone('UTC');
                    break;
                case 'daily':
                default:
                    $schedule->command('backup:database --verify')
                             ->dailyAt($time)
                             ->withoutOverlapping()
                             ->timezone('UTC');
                    break;
            }
        }

        // Verify backup integrity weekly
        $schedule->command('backup:verify --recent=7')
                 ->weeklyOn(0, '03:00') // Sunday at 3 AM
                 ->withoutOverlapping()
                 ->timezone('UTC');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
} 