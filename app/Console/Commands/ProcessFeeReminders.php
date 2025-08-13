<?php

namespace App\Console\Commands;

use App\Services\FeeNotificationService;
use App\Models\AcademicTerm;
use Illuminate\Console\Command;

class ProcessFeeReminders extends Command
{
    protected $signature = 'fees:send-reminders 
                          {--term= : Academic term ID}
                          {--days-before=7 : Send due date reminders X days before}
                          {--dry-run : Preview what would be sent without actually sending}';

    protected $description = 'Send automated fee payment reminders';

    protected FeeNotificationService $feeNotificationService;

    public function __construct(FeeNotificationService $feeNotificationService)
    {
        parent::__construct();
        $this->feeNotificationService = $feeNotificationService;
    }

    public function handle(): int
    {
        $termId = $this->option('term');
        $daysBefore = (int) $this->option('days-before');
        $dryRun = $this->option('dry-run');

        $term = $termId ? AcademicTerm::find($termId) : AcademicTerm::current()->first();

        if (!$term) {
            $this->error('No academic term found.');
            return 1;
        }

        $this->info("Processing fee reminders for term: {$term->name}");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No notifications will be sent');
        }

        // Send overdue reminders
        $this->info('Sending overdue payment reminders...');
        if (!$dryRun) {
            $overdueResults = $this->feeNotificationService->sendFeeReminders($term);
            $this->displayResults('Overdue Reminders', $overdueResults);
        } else {
            $this->info('Would send overdue reminders to students with overdue payments');
        }

        // Send due date approaching reminders
        $this->info("Sending due date approaching reminders ({$daysBefore} days before)...");
        if (!$dryRun) {
            $upcomingResults = $this->feeNotificationService->sendDueDateApproachingNotifications($daysBefore);
            $this->displayResults('Upcoming Due Date Reminders', $upcomingResults);
        } else {
            $this->info("Would send reminders for payments due in {$daysBefore} days");
        }

        $this->info('Fee reminder processing completed.');
        return 0;
    }

    protected function displayResults(string $type, array $results): void
    {
        $this->info("\n{$type} Results:");
        $this->info("Total processed: {$results['total_processed']}");
        $this->info("Successful: {$results['successful_notifications']}");
        $this->info("Failed: {$results['failed_notifications']}");

        if (!empty($results['errors'])) {
            $this->warn('Errors occurred:');
            foreach ($results['errors'] as $error) {
                $this->error("Student ID {$error['student_id']}: {$error['error']}");
            }
        }
    }
} 