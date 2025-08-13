<?php

namespace App\Console\Commands;

use App\Services\FeeCalculationService;
use App\Models\AcademicTerm;
use Illuminate\Console\Command;

class ProcessLateFees extends Command
{
    protected $signature = 'fees:process-late-fees 
                          {--term= : Academic term ID}
                          {--dry-run : Preview what would be processed without actually applying fees}';

    protected $description = 'Process and apply late fees for overdue payments';

    protected FeeCalculationService $feeCalculationService;

    public function __construct(FeeCalculationService $feeCalculationService)
    {
        parent::__construct();
        $this->feeCalculationService = $feeCalculationService;
    }

    public function handle(): int
    {
        $termId = $this->option('term');
        $dryRun = $this->option('dry-run');

        $term = $termId ? AcademicTerm::find($termId) : null;

        if ($termId && !$term) {
            $this->error('Academic term not found.');
            return 1;
        }

        $termName = $term ? $term->name : 'all terms';
        $this->info("Processing late fees for: {$termName}");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No late fees will be applied');
        }

        if (!$dryRun) {
            $processedCount = $this->feeCalculationService->processLateFees($term);
            $this->info("Successfully processed late fees for {$processedCount} payments.");
        } else {
            // In dry run mode, we would show what would be processed
            $this->info('Would process late fees for eligible overdue payments');
        }

        return 0;
    }
} 