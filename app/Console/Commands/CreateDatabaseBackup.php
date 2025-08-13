<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Exception;

class CreateDatabaseBackup extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backup:database 
                            {--type=full : Type of backup (full, incremental)}
                            {--verify : Verify backup after creation}
                            {--force : Force backup even if recent backup exists}';

    /**
     * The console command description.
     */
    protected $description = 'Create a database backup with optional verification';

    protected $backupService;

    public function __construct(DatabaseBackupService $backupService)
    {
        parent::__construct();
        $this->backupService = $backupService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting database backup...');
        
        try {
            // Check if recent backup exists (unless forced)
            if (!$this->option('force') && $this->hasRecentBackup()) {
                $this->warn('A recent backup already exists. Use --force to override.');
                return self::SUCCESS;
            }

            $options = [
                'type' => $this->option('type'),
            ];

            // Create backup
            $this->info('Creating backup...');
            $metadata = $this->backupService->createBackup($options);

            $this->info("Backup created successfully:");
            $this->table(['Property', 'Value'], [
                ['Filename', $metadata['filename']],
                ['Size', $this->formatBytes($metadata['size'])],
                ['Tables', $metadata['tables_count']],
                ['Records', number_format($metadata['records_count'])],
                ['Duration', $metadata['duration'] . 's'],
                ['Encrypted', $metadata['encrypted'] ? 'Yes' : 'No'],
                ['Checksum', substr($metadata['checksum'], 0, 16) . '...'],
            ]);

            // Verify backup if requested
            if ($this->option('verify')) {
                $this->info('Verifying backup integrity...');
                $backupPath = "backups/{$metadata['filename']}";
                
                if ($this->backupService->verifyBackup($backupPath, $metadata['checksum'])) {
                    $this->info('✓ Backup verification successful');
                } else {
                    $this->error('✗ Backup verification failed');
                    return self::FAILURE;
                }
            }

            $this->info('Database backup completed successfully!');
            return self::SUCCESS;

        } catch (Exception $e) {
            $this->error("Backup failed: " . $e->getMessage());
            Log::error('Backup command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return self::FAILURE;
        }
    }

    /**
     * Check if a recent backup exists.
     */
    protected function hasRecentBackup(): bool
    {
        $backups = $this->backupService->listBackups();
        
        if (empty($backups)) {
            return false;
        }

        $latestBackup = $backups[0];
        $backupAge = now()->diffInHours($latestBackup['created_at']);
        $maxAge = config('backup.min_interval_hours', 6);

        return $backupAge < $maxAge;
    }

    /**
     * Format bytes into human readable format.
     */
    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
} 