<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Exception;

class VerifyBackups extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backup:verify 
                            {filename? : Specific backup filename to verify}
                            {--all : Verify all available backups}
                            {--recent=5 : Number of recent backups to verify}';

    /**
     * The console command description.
     */
    protected $description = 'Verify the integrity of database backups';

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
        try {
            if ($filename = $this->argument('filename')) {
                return $this->verifySingleBackup($filename);
            }

            if ($this->option('all')) {
                return $this->verifyAllBackups();
            }

            $recentCount = (int) $this->option('recent');
            return $this->verifyRecentBackups($recentCount);

        } catch (Exception $e) {
            $this->error("Verification failed: " . $e->getMessage());
            Log::error('Backup verification command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return self::FAILURE;
        }
    }

    /**
     * Verify a single backup file.
     */
    protected function verifySingleBackup(string $filename): int
    {
        $this->info("Verifying backup: {$filename}");
        
        $backupPath = "backups/{$filename}";
        
        if ($this->backupService->verifyBackup($backupPath)) {
            $this->info("✓ Backup verification successful: {$filename}");
            return self::SUCCESS;
        } else {
            $this->error("✗ Backup verification failed: {$filename}");
            return self::FAILURE;
        }
    }

    /**
     * Verify all available backups.
     */
    protected function verifyAllBackups(): int
    {
        $this->info('Verifying all available backups...');
        
        $backups = $this->backupService->listBackups();
        
        if (empty($backups)) {
            $this->warn('No backups found to verify.');
            return self::SUCCESS;
        }

        $results = [];
        $failedCount = 0;

        foreach ($backups as $backup) {
            $backupPath = "backups/{$backup['filename']}";
            $isValid = $this->backupService->verifyBackup($backupPath, $backup['checksum'] ?? null);
            
            $results[] = [
                'filename' => $backup['filename'],
                'created' => $backup['created_at'],
                'size' => $this->formatBytes($backup['size']),
                'status' => $isValid ? '✓ Valid' : '✗ Invalid'
            ];

            if (!$isValid) {
                $failedCount++;
            }
        }

        $this->table(['Filename', 'Created', 'Size', 'Status'], $results);

        if ($failedCount > 0) {
            $this->error("{$failedCount} backup(s) failed verification.");
            
            // Log failed verifications
            AuditService::logSecurityEvent(
                'backup_verification_failures',
                'Multiple backup verifications failed',
                ['failed_count' => $failedCount, 'total_count' => count($backups)]
            );
            
            return self::FAILURE;
        } else {
            $this->info("All " . count($backups) . " backup(s) verified successfully.");
            return self::SUCCESS;
        }
    }

    /**
     * Verify recent backups.
     */
    protected function verifyRecentBackups(int $count): int
    {
        $this->info("Verifying {$count} most recent backups...");
        
        $backups = $this->backupService->listBackups();
        $recentBackups = array_slice($backups, 0, $count);
        
        if (empty($recentBackups)) {
            $this->warn('No recent backups found to verify.');
            return self::SUCCESS;
        }

        $results = [];
        $failedCount = 0;

        foreach ($recentBackups as $backup) {
            $backupPath = "backups/{$backup['filename']}";
            $isValid = $this->backupService->verifyBackup($backupPath, $backup['checksum'] ?? null);
            
            $results[] = [
                'filename' => $backup['filename'],
                'created' => $backup['created_at'],
                'size' => $this->formatBytes($backup['size']),
                'status' => $isValid ? '✓ Valid' : '✗ Invalid'
            ];

            if (!$isValid) {
                $failedCount++;
            }
        }

        $this->table(['Filename', 'Created', 'Size', 'Status'], $results);

        if ($failedCount > 0) {
            $this->error("{$failedCount} recent backup(s) failed verification.");
            return self::FAILURE;
        } else {
            $this->info("All {$count} recent backup(s) verified successfully.");
            return self::SUCCESS;
        }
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