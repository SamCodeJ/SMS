<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Exception;

class DatabaseBackupService
{
    protected $backupDisk;
    protected $maxBackups;
    protected $encryptBackups;
    
    public function __construct()
    {
        $this->backupDisk = config('backup.disk', 'local');
        $this->maxBackups = config('backup.max_backups', 30);
        $this->encryptBackups = config('backup.encrypt', true);
    }

    /**
     * Create a full database backup.
     */
    public function createBackup(array $options = []): array
    {
        $startTime = microtime(true);
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "backup_{$timestamp}.sql";
        $encryptedFilename = $this->encryptBackups ? $filename . '.enc' : $filename;
        
        try {
            // Create the backup
            $backupPath = $this->performBackup($filename, $options);
            
            // Encrypt if enabled
            if ($this->encryptBackups) {
                $encryptedPath = $this->encryptBackup($backupPath, $encryptedFilename);
                // Remove unencrypted backup
                Storage::disk($this->backupDisk)->delete($backupPath);
                $backupPath = $encryptedPath;
            }
            
            // Verify backup integrity
            $checksum = $this->generateChecksum($backupPath);
            $fileSize = Storage::disk($this->backupDisk)->size($backupPath);
            
            // Create backup metadata
            $metadata = [
                'filename' => basename($backupPath),
                'created_at' => Carbon::now(),
                'size' => $fileSize,
                'checksum' => $checksum,
                'encrypted' => $this->encryptBackups,
                'tables_count' => $this->getTablesCount(),
                'records_count' => $this->getRecordsCount(),
                'duration' => round(microtime(true) - $startTime, 2),
                'type' => $options['type'] ?? 'full',
                'status' => 'completed'
            ];
            
            // Save metadata
            $this->saveBackupMetadata($metadata);
            
            // Clean up old backups
            $this->cleanupOldBackups();
            
            // Log successful backup
            Log::info('Database backup created successfully', $metadata);
            
            // Log to audit trail
            AuditService::logSecurityEvent(
                'database_backup_created',
                'Database backup created successfully' . (app()->runningInConsole() ? ' (automated)' : ''),
                [
                    'filename' => $metadata['filename'],
                    'size' => $metadata['size'],
                    'duration' => $metadata['duration'],
                    'source' => app()->runningInConsole() ? 'console' : 'web'
                ]
            );

            return $metadata;
            
        } catch (Exception $e) {
            Log::error('Database backup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Log failed backup attempt
            AuditService::logSecurityEvent(
                'database_backup_failed',
                'Database backup failed' . (app()->runningInConsole() ? ' (automated)' : ''),
                [
                    'error' => $e->getMessage(),
                    'source' => app()->runningInConsole() ? 'console' : 'web'
                ]
            );
            
            throw new Exception("Backup failed: " . $e->getMessage());
        }
    }

    /**
     * Perform the actual database backup.
     */
    protected function performBackup(string $filename, array $options = []): string
    {
        $databaseType = config('database.default');
        $connection = config("database.connections.{$databaseType}");
        
        if ($databaseType === 'mysql') {
            return $this->performMysqlBackup($filename, $connection, $options);
        } else {
            throw new Exception("Unsupported database type: {$databaseType}");
        }
    }

    /**
     * Perform MySQL backup using mysqldump.
     */
    protected function performMysqlBackup(string $filename, array $connection, array $options = []): string
    {
        $host = $connection['host'];
        $port = $connection['port'] ?? 3306;
        $database = $connection['database'];
        $username = $connection['username'];
        $password = $connection['password'];
        
        $backupPath = "backups/{$filename}";
        $fullPath = Storage::disk($this->backupDisk)->path($backupPath);
        
        // Ensure backup directory exists
        Storage::disk($this->backupDisk)->makeDirectory('backups');
        
        // Build mysqldump command
        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --password=%s --single-transaction --routines --triggers --add-drop-table --add-locks --extended-insert %s > %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($database),
            escapeshellarg($fullPath)
        );
        
        // Execute backup command
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new Exception("mysqldump failed with return code: {$returnCode}");
        }
        
        if (!Storage::disk($this->backupDisk)->exists($backupPath)) {
            throw new Exception("Backup file was not created: {$backupPath}");
        }
        
        return $backupPath;
    }

    /**
     * Generate checksum for backup verification.
     */
    protected function generateChecksum(string $backupPath): string
    {
        $content = Storage::disk($this->backupDisk)->get($backupPath);
        return hash('sha256', $content);
    }

    /**
     * Get database tables count.
     */
    protected function getTablesCount(): int
    {
        try {
            return DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = ?", [config('database.connections.mysql.database')])[0]->count;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Get total records count.
     */
    protected function getRecordsCount(): int
    {
        try {
            $totalRecords = 0;
            $tables = $this->getAllTables();
            
            foreach ($tables as $table) {
                $count = DB::table($table)->count();
                $totalRecords += $count;
            }
            
            return $totalRecords;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Get all database tables.
     */
    protected function getAllTables(): array
    {
        try {
            $tables = DB::select("SHOW TABLES");
            $key = 'Tables_in_' . config('database.connections.mysql.database');
            return array_map(function($table) use ($key) {
                return $table->$key;
            }, $tables);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Save backup metadata.
     */
    protected function saveBackupMetadata(array $metadata): void
    {
        $metadataFile = 'backups/metadata.json';
        $existingMetadata = [];
        
        if (Storage::disk($this->backupDisk)->exists($metadataFile)) {
            $existingMetadata = json_decode(Storage::disk($this->backupDisk)->get($metadataFile), true) ?: [];
        }
        
        $existingMetadata[] = $metadata;
        
        Storage::disk($this->backupDisk)->put($metadataFile, json_encode($existingMetadata, JSON_PRETTY_PRINT));
    }

    /**
     * Clean up old backups.
     */
    protected function cleanupOldBackups(): void
    {
        $backups = $this->listBackups();
        
        if (count($backups) > $this->maxBackups) {
            $backupsToDelete = array_slice($backups, $this->maxBackups);
            
            foreach ($backupsToDelete as $backup) {
                $this->deleteBackup($backup['filename']);
            }
        }
    }

    /**
     * List all backups.
     */
    public function listBackups(): array
    {
        $backups = [];
        $metadataFile = 'backups/metadata.json';
        
        if (Storage::disk($this->backupDisk)->exists($metadataFile)) {
            $metadata = json_decode(Storage::disk($this->backupDisk)->get($metadataFile), true);
            $backups = $metadata ?: [];
        }
        
        // Sort by creation date (newest first)
        usort($backups, function($a, $b) {
            return Carbon::parse($b['created_at'])->timestamp - Carbon::parse($a['created_at'])->timestamp;
        });
        
        return $backups;
    }

    /**
     * Delete a backup.
     */
    public function deleteBackup(string $filename): bool
    {
        try {
            $backupPath = "backups/{$filename}";
            
            if (Storage::disk($this->backupDisk)->exists($backupPath)) {
                Storage::disk($this->backupDisk)->delete($backupPath);
            }
            
            $this->removeBackupFromMetadata($filename);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Remove backup from metadata.
     */
    protected function removeBackupFromMetadata(string $filename): void
    {
        $metadataFile = 'backups/metadata.json';
        
        if (Storage::disk($this->backupDisk)->exists($metadataFile)) {
            $metadata = json_decode(Storage::disk($this->backupDisk)->get($metadataFile), true) ?: [];
            
            $metadata = array_filter($metadata, function($backup) use ($filename) {
                return $backup['filename'] !== $filename;
            });
            
            Storage::disk($this->backupDisk)->put($metadataFile, json_encode(array_values($metadata), JSON_PRETTY_PRINT));
        }
    }

    /**
     * Encrypt backup file.
     */
    protected function encryptBackup(string $sourcePath, string $encryptedFilename): string
    {
        $sourceContent = Storage::disk($this->backupDisk)->get($sourcePath);
        $encryptedContent = encrypt($sourceContent);
        
        $encryptedPath = "backups/{$encryptedFilename}";
        Storage::disk($this->backupDisk)->put($encryptedPath, $encryptedContent);
        
        return $encryptedPath;
    }

    /**
     * Verify backup integrity.
     */
    public function verifyBackup(string $backupPath, string $expectedChecksum = null): bool
    {
        try {
            if (!Storage::disk($this->backupDisk)->exists($backupPath)) {
                return false;
            }
            
            $currentChecksum = $this->generateChecksum($backupPath);
            
            if ($expectedChecksum) {
                return hash_equals($expectedChecksum, $currentChecksum);
            }
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
} 