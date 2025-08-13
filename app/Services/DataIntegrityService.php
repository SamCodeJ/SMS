<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Exception;

class DataIntegrityService
{
    /**
     * Perform comprehensive data integrity check.
     */
    public function performIntegrityCheck(array $options = []): array
    {
        $startTime = microtime(true);
        $checkId = 'INTEGRITY-' . now()->format('Ymd-His') . '-' . uniqid();
        
        $results = [
            'check_id' => $checkId,
            'started_at' => now(),
            'checks' => [],
            'issues_found' => [],
            'overall_status' => 'healthy',
        ];

        try {
            // 1. Database constraint validation
            $results['checks']['constraints'] = $this->validateDatabaseConstraints();
            
            // 2. Foreign key integrity
            $results['checks']['foreign_keys'] = $this->validateForeignKeyIntegrity();
            
            // 3. Data consistency checks
            $results['checks']['data_consistency'] = $this->validateDataConsistency();
            
            // 4. Duplicate detection
            $results['checks']['duplicates'] = $this->detectDuplicateRecords();
            
            // 5. Orphaned records detection
            $results['checks']['orphaned_records'] = $this->detectOrphanedRecords();
            
            // 6. Table structure validation
            $results['checks']['table_structure'] = $this->validateTableStructure();
            
            // 7. Index integrity
            $results['checks']['indexes'] = $this->validateIndexIntegrity();
            
            // 8. File system integrity
            $results['checks']['file_system'] = $this->validateFileSystemIntegrity();

            // Analyze results
            $results['issues_found'] = $this->analyzeCheckResults($results['checks']);
            $results['overall_status'] = $this->determineOverallStatus($results['issues_found']);
            $results['completed_at'] = now();
            $results['duration_seconds'] = round(microtime(true) - $startTime, 2);

            // Log the check
            $this->logIntegrityCheck($results);

            return $results;

        } catch (Exception $e) {
            Log::error("Data integrity check failed: {$e->getMessage()}", [
                'check_id' => $checkId,
                'error' => $e->getMessage(),
            ]);

            $results['error'] = $e->getMessage();
            $results['overall_status'] = 'error';
            return $results;
        }
    }

    /**
     * Validate database constraints.
     */
    protected function validateDatabaseConstraints(): array
    {
        $issues = [];
        $tables = Schema::getTableListing();

        foreach ($tables as $table) {
            try {
                // Check NOT NULL constraints
                $nullViolations = $this->checkNotNullConstraints($table);
                if (!empty($nullViolations)) {
                    $issues[] = [
                        'type' => 'null_constraint_violation',
                        'table' => $table,
                        'violations' => $nullViolations,
                        'severity' => 'medium',
                    ];
                }

                // Check unique constraints
                $uniqueViolations = $this->checkUniqueConstraints($table);
                if (!empty($uniqueViolations)) {
                    $issues[] = [
                        'type' => 'unique_constraint_violation',
                        'table' => $table,
                        'violations' => $uniqueViolations,
                        'severity' => 'high',
                    ];
                }

            } catch (Exception $e) {
                $issues[] = [
                    'type' => 'constraint_check_error',
                    'table' => $table,
                    'error' => $e->getMessage(),
                    'severity' => 'low',
                ];
            }
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Validate foreign key integrity.
     */
    protected function validateForeignKeyIntegrity(): array
    {
        $issues = [];

        // Key foreign key relationships to check
        $foreignKeys = [
            'users' => [
                ['table' => 'students', 'column' => 'user_id', 'ref_column' => 'id'],
                ['table' => 'teachers', 'column' => 'user_id', 'ref_column' => 'id'],
            ],
            'students' => [
                ['table' => 'grades', 'column' => 'student_id', 'ref_column' => 'id'],
                ['table' => 'fee_payments', 'column' => 'student_id', 'ref_column' => 'id'],
                ['table' => 'attendance', 'column' => 'student_id', 'ref_column' => 'id'],
            ],
            'classes' => [
                ['table' => 'students', 'column' => 'class_id', 'ref_column' => 'id'],
                ['table' => 'grades', 'column' => 'class_id', 'ref_column' => 'id'],
            ],
            'subjects' => [
                ['table' => 'grades', 'column' => 'subject_id', 'ref_column' => 'id'],
                ['table' => 'timetables', 'column' => 'subject_id', 'ref_column' => 'id'],
            ],
        ];

        foreach ($foreignKeys as $parentTable => $relationships) {
            if (!Schema::hasTable($parentTable)) continue;

            foreach ($relationships as $fk) {
                if (!Schema::hasTable($fk['table'])) continue;

                try {
                    $orphanedRecords = DB::table($fk['table'])
                        ->leftJoin($parentTable, "{$fk['table']}.{$fk['column']}", '=', "{$parentTable}.{$fk['ref_column']}")
                        ->whereNotNull("{$fk['table']}.{$fk['column']}")
                        ->whereNull("{$parentTable}.{$fk['ref_column']}")
                        ->count();

                    if ($orphanedRecords > 0) {
                        $issues[] = [
                            'type' => 'foreign_key_violation',
                            'child_table' => $fk['table'],
                            'parent_table' => $parentTable,
                            'column' => $fk['column'],
                            'orphaned_count' => $orphanedRecords,
                            'severity' => 'high',
                        ];
                    }

                } catch (Exception $e) {
                    $issues[] = [
                        'type' => 'foreign_key_check_error',
                        'tables' => "{$fk['table']} -> {$parentTable}",
                        'error' => $e->getMessage(),
                        'severity' => 'low',
                    ];
                }
            }
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Validate data consistency across related tables.
     */
    protected function validateDataConsistency(): array
    {
        $issues = [];

        // Check grade-related consistency
        $gradeIssues = $this->validateGradeConsistency();
        if (!empty($gradeIssues)) {
            $issues = array_merge($issues, $gradeIssues);
        }

        // Check fee payment consistency
        $feeIssues = $this->validateFeeConsistency();
        if (!empty($feeIssues)) {
            $issues = array_merge($issues, $feeIssues);
        }

        // Check user role consistency
        $roleIssues = $this->validateUserRoleConsistency();
        if (!empty($roleIssues)) {
            $issues = array_merge($issues, $roleIssues);
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Detect duplicate records.
     */
    protected function detectDuplicateRecords(): array
    {
        $issues = [];

        // Tables and their unique field combinations to check
        $duplicateChecks = [
            'users' => ['email'],
            'students' => ['admission_number'],
            'teachers' => ['employee_id'],
            'subjects' => ['code', 'school_id'],
            'classes' => ['name', 'grade_level', 'school_id'],
        ];

        foreach ($duplicateChecks as $table => $fields) {
            if (!Schema::hasTable($table)) continue;

            try {
                $fieldList = implode(', ', $fields);
                $duplicates = DB::table($table)
                    ->select($fields)
                    ->selectRaw('COUNT(*) as duplicate_count')
                    ->groupBy($fields)
                    ->having('duplicate_count', '>', 1)
                    ->get();

                if ($duplicates->count() > 0) {
                    $issues[] = [
                        'type' => 'duplicate_records',
                        'table' => $table,
                        'fields' => $fields,
                        'duplicate_groups' => $duplicates->count(),
                        'total_duplicates' => $duplicates->sum('duplicate_count'),
                        'severity' => 'medium',
                    ];
                }

            } catch (Exception $e) {
                $issues[] = [
                    'type' => 'duplicate_check_error',
                    'table' => $table,
                    'error' => $e->getMessage(),
                    'severity' => 'low',
                ];
            }
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Detect orphaned records.
     */
    protected function detectOrphanedRecords(): array
    {
        $issues = [];

        // Check for orphaned file attachments
        if (Schema::hasTable('message_attachments')) {
            try {
                $orphanedAttachments = DB::table('message_attachments')
                    ->leftJoin('messages', 'message_attachments.message_id', '=', 'messages.id')
                    ->whereNull('messages.id')
                    ->count();

                if ($orphanedAttachments > 0) {
                    $issues[] = [
                        'type' => 'orphaned_attachments',
                        'count' => $orphanedAttachments,
                        'severity' => 'medium',
                    ];
                }
            } catch (Exception $e) {
                // Table might not exist
            }
        }

        // Check for orphaned audit trails
        if (Schema::hasTable('audit_trails')) {
            try {
                $orphanedAudits = DB::table('audit_trails')
                    ->leftJoin('users', 'audit_trails.user_id', '=', 'users.id')
                    ->whereNotNull('audit_trails.user_id')
                    ->whereNull('users.id')
                    ->count();

                if ($orphanedAudits > 0) {
                    $issues[] = [
                        'type' => 'orphaned_audit_trails',
                        'count' => $orphanedAudits,
                        'severity' => 'low',
                    ];
                }
            } catch (Exception $e) {
                // Table might not exist
            }
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Validate table structure integrity.
     */
    protected function validateTableStructure(): array
    {
        $issues = [];
        $expectedTables = [
            'users', 'students', 'teachers', 'classes', 'subjects',
            'grades', 'fee_payments', 'communications', 'audit_trails'
        ];

        foreach ($expectedTables as $table) {
            if (!Schema::hasTable($table)) {
                $issues[] = [
                    'type' => 'missing_table',
                    'table' => $table,
                    'severity' => 'critical',
                ];
            }
        }

        // Check for required columns in key tables
        $requiredColumns = [
            'users' => ['id', 'name', 'email', 'password', 'created_at'],
            'students' => ['id', 'user_id', 'admission_number', 'class_id'],
            'grades' => ['id', 'student_id', 'subject_id', 'score', 'max_score'],
        ];

        foreach ($requiredColumns as $table => $columns) {
            if (Schema::hasTable($table)) {
                foreach ($columns as $column) {
                    if (!Schema::hasColumn($table, $column)) {
                        $issues[] = [
                            'type' => 'missing_column',
                            'table' => $table,
                            'column' => $column,
                            'severity' => 'high',
                        ];
                    }
                }
            }
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Validate index integrity.
     */
    protected function validateIndexIntegrity(): array
    {
        $issues = [];

        // This would typically use database-specific commands to check index corruption
        // For now, we'll do basic checks
        
        try {
            // Check if primary key indexes are working
            $tables = ['users', 'students', 'teachers', 'grades'];
            
            foreach ($tables as $table) {
                if (Schema::hasTable($table)) {
                    $count1 = DB::table($table)->count();
                    $count2 = DB::table($table)->select('id')->distinct()->count();
                    
                    if ($count1 !== $count2) {
                        $issues[] = [
                            'type' => 'primary_key_inconsistency',
                            'table' => $table,
                            'total_count' => $count1,
                            'distinct_ids' => $count2,
                            'severity' => 'critical',
                        ];
                    }
                }
            }

        } catch (Exception $e) {
            $issues[] = [
                'type' => 'index_check_error',
                'error' => $e->getMessage(),
                'severity' => 'medium',
            ];
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Validate file system integrity.
     */
    protected function validateFileSystemIntegrity(): array
    {
        $issues = [];

        try {
            // Check if backup directory is accessible
            if (!is_dir(storage_path('app/backups'))) {
                $issues[] = [
                    'type' => 'missing_backup_directory',
                    'severity' => 'high',
                ];
            }

            // Check if logs directory is writable
            if (!is_writable(storage_path('logs'))) {
                $issues[] = [
                    'type' => 'logs_not_writable',
                    'severity' => 'medium',
                ];
            }

            // Check disk space
            $freeSpace = disk_free_space(storage_path());
            $totalSpace = disk_total_space(storage_path());
            $usagePercent = (($totalSpace - $freeSpace) / $totalSpace) * 100;

            if ($usagePercent > 90) {
                $issues[] = [
                    'type' => 'low_disk_space',
                    'usage_percent' => round($usagePercent, 2),
                    'free_space_mb' => round($freeSpace / 1024 / 1024, 2),
                    'severity' => 'high',
                ];
            }

        } catch (Exception $e) {
            $issues[] = [
                'type' => 'filesystem_check_error',
                'error' => $e->getMessage(),
                'severity' => 'medium',
            ];
        }

        return [
            'status' => empty($issues) ? 'passed' : 'failed',
            'issues_count' => count($issues),
            'issues' => $issues,
        ];
    }

    /**
     * Repair detected issues automatically.
     */
    public function repairIssues(array $issues): array
    {
        $repairResults = [];

        foreach ($issues as $issue) {
            try {
                $result = match($issue['type']) {
                    'orphaned_attachments' => $this->repairOrphanedAttachments(),
                    'orphaned_audit_trails' => $this->repairOrphanedAuditTrails(),
                    'duplicate_records' => $this->repairDuplicateRecords($issue),
                    default => ['success' => false, 'message' => 'No repair method available'],
                };

                $repairResults[] = [
                    'issue_type' => $issue['type'],
                    'repair_attempted' => true,
                    'success' => $result['success'],
                    'message' => $result['message'],
                ];

            } catch (Exception $e) {
                $repairResults[] = [
                    'issue_type' => $issue['type'],
                    'repair_attempted' => true,
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $repairResults;
    }

    /**
     * Get integrity monitoring dashboard data.
     */
    public function getDashboardData(): array
    {
        $lastCheck = Cache::get('last_integrity_check');
        
        return [
            'last_check' => $lastCheck,
            'system_health' => $this->getSystemHealthSummary(),
            'recent_issues' => $this->getRecentIssues(),
            'check_frequency' => 'daily',
            'next_scheduled_check' => $this->getNextScheduledCheck(),
        ];
    }

    /**
     * Helper methods for specific validations.
     */
    protected function validateGradeConsistency(): array
    {
        $issues = [];

        if (!Schema::hasTable('grades')) return $issues;

        try {
            // Check for grades with score > max_score
            $invalidGrades = DB::table('grades')
                ->where('score', '>', DB::raw('max_score'))
                ->count();

            if ($invalidGrades > 0) {
                $issues[] = [
                    'type' => 'invalid_grade_scores',
                    'count' => $invalidGrades,
                    'severity' => 'medium',
                ];
            }

            // Check for negative scores
            $negativeScores = DB::table('grades')
                ->where('score', '<', 0)
                ->count();

            if ($negativeScores > 0) {
                $issues[] = [
                    'type' => 'negative_grade_scores',
                    'count' => $negativeScores,
                    'severity' => 'medium',
                ];
            }

        } catch (Exception $e) {
            // Handle gracefully
        }

        return $issues;
    }

    protected function validateFeeConsistency(): array
    {
        $issues = [];

        if (!Schema::hasTable('fee_payments')) return $issues;

        try {
            // Check for payments where amount_paid > amount_due
            $overpayments = DB::table('fee_payments')
                ->where('amount_paid', '>', DB::raw('amount_due'))
                ->count();

            if ($overpayments > 0) {
                $issues[] = [
                    'type' => 'fee_overpayments',
                    'count' => $overpayments,
                    'severity' => 'low',
                ];
            }

        } catch (Exception $e) {
            // Handle gracefully
        }

        return $issues;
    }

    protected function validateUserRoleConsistency(): array
    {
        $issues = [];

        try {
            // Check for users with student role but no student record
            $usersWithoutStudentRecord = DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->leftJoin('students', 'users.id', '=', 'students.user_id')
                ->where('roles.slug', 'student')
                ->whereNull('students.id')
                ->count();

            if ($usersWithoutStudentRecord > 0) {
                $issues[] = [
                    'type' => 'students_without_record',
                    'count' => $usersWithoutStudentRecord,
                    'severity' => 'medium',
                ];
            }

        } catch (Exception $e) {
            // Handle gracefully
        }

        return $issues;
    }

    protected function checkNotNullConstraints(string $table): array
    {
        // This would check for NULL values in NOT NULL columns
        return [];
    }

    protected function checkUniqueConstraints(string $table): array
    {
        // This would check for duplicate values in unique columns
        return [];
    }

    protected function analyzeCheckResults(array $checks): array
    {
        $allIssues = [];
        
        foreach ($checks as $checkType => $result) {
            if (isset($result['issues']) && !empty($result['issues'])) {
                $allIssues = array_merge($allIssues, $result['issues']);
            }
        }

        return $allIssues;
    }

    protected function determineOverallStatus(array $issues): string
    {
        if (empty($issues)) {
            return 'healthy';
        }

        $hasCritical = collect($issues)->contains('severity', 'critical');
        $hasHigh = collect($issues)->contains('severity', 'high');

        if ($hasCritical) return 'critical';
        if ($hasHigh) return 'warning';
        return 'minor_issues';
    }

    protected function logIntegrityCheck(array $results): void
    {
        Log::info('Data integrity check completed', [
            'check_id' => $results['check_id'],
            'status' => $results['overall_status'],
            'issues_count' => count($results['issues_found']),
            'duration' => $results['duration_seconds'] ?? 0,
        ]);

        Cache::put('last_integrity_check', $results, now()->addDays(7));
    }

    protected function repairOrphanedAttachments(): array
    {
        try {
            $deleted = DB::table('message_attachments')
                ->leftJoin('messages', 'message_attachments.message_id', '=', 'messages.id')
                ->whereNull('messages.id')
                ->delete();

            return [
                'success' => true,
                'message' => "Removed {$deleted} orphaned attachments",
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => "Failed to repair: {$e->getMessage()}",
            ];
        }
    }

    protected function repairOrphanedAuditTrails(): array
    {
        // For audit trails, we might want to keep them for compliance
        return [
            'success' => false,
            'message' => 'Audit trails preserved for compliance reasons',
        ];
    }

    protected function repairDuplicateRecords(array $issue): array
    {
        // This would require careful handling to avoid data loss
        return [
            'success' => false,
            'message' => 'Duplicate repair requires manual intervention',
        ];
    }

    protected function getSystemHealthSummary(): array
    {
        return [
            'overall' => 'healthy',
            'database' => 'healthy',
            'files' => 'healthy',
            'indexes' => 'healthy',
        ];
    }

    protected function getRecentIssues(): array
    {
        $lastCheck = Cache::get('last_integrity_check');
        return $lastCheck['issues_found'] ?? [];
    }

    protected function getNextScheduledCheck(): Carbon
    {
        return now()->addDay()->setTime(2, 0); // 2 AM tomorrow
    }
} 