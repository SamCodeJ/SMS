<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Settings
    |--------------------------------------------------------------------------
    |
    | Configuration settings for the database backup system
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Storage Disk
    |--------------------------------------------------------------------------
    |
    | The disk where backups will be stored. This should correspond to a
    | disk configured in config/filesystems.php
    |
    */
    'disk' => env('BACKUP_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Backup Encryption
    |--------------------------------------------------------------------------
    |
    | Whether to encrypt backup files. When enabled, backups will be encrypted
    | using Laravel's built-in encryption before storage.
    |
    */
    'encrypt' => env('BACKUP_ENCRYPT', true),

    /*
    |--------------------------------------------------------------------------
    | Maximum Backups
    |--------------------------------------------------------------------------
    |
    | The maximum number of backups to keep. Older backups will be automatically
    | deleted when this limit is exceeded.
    |
    */
    'max_backups' => env('BACKUP_MAX_COUNT', 30),

    /*
    |--------------------------------------------------------------------------
    | Minimum Backup Interval
    |--------------------------------------------------------------------------
    |
    | The minimum number of hours between automatic backups. This prevents
    | excessive backup creation when running automated tasks.
    |
    */
    'min_interval_hours' => env('BACKUP_MIN_INTERVAL', 6),

    /*
    |--------------------------------------------------------------------------
    | Backup Schedule
    |--------------------------------------------------------------------------
    |
    | When automatic backups should be created. This is used by the
    | task scheduler to determine when to run backups.
    |
    */
    'schedule' => [
        'enabled' => env('BACKUP_SCHEDULE_ENABLED', true),
        'frequency' => env('BACKUP_FREQUENCY', 'daily'), // daily, weekly, hourly
        'time' => env('BACKUP_TIME', '02:00'), // Time for daily backups (24h format)
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Verification
    |--------------------------------------------------------------------------
    |
    | Settings for backup verification and integrity checking
    |
    */
    'verification' => [
        'enabled' => env('BACKUP_VERIFY_ENABLED', true),
        'algorithm' => 'sha256', // Hashing algorithm for checksums
        'auto_verify' => env('BACKUP_AUTO_VERIFY', true), // Verify after creation
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Notifications
    |--------------------------------------------------------------------------
    |
    | Configure who gets notified about backup status
    |
    */
    'notifications' => [
        'enabled' => env('BACKUP_NOTIFICATIONS_ENABLED', true),
        'on_failure' => env('BACKUP_NOTIFY_FAILURE', true),
        'recipients' => [
            // Add email addresses of administrators who should be notified
            env('BACKUP_ADMIN_EMAIL', 'admin@school.edu'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Types
    |--------------------------------------------------------------------------
    |
    | Different types of backups that can be performed
    |
    */
    'types' => [
        'full' => [
            'description' => 'Complete database backup including all tables',
            'includes' => ['*'], // All tables
            'excludes' => [], // No exclusions
        ],
        'essential' => [
            'description' => 'Essential data only (excludes logs and temporary data)',
            'includes' => ['*'],
            'excludes' => [
                'audit_trails',
                'sessions',
                'cache',
                'failed_jobs',
                'job_batches',
            ],
        ],
        'structure' => [
            'description' => 'Database structure only (no data)',
            'structure_only' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Remote Storage
    |--------------------------------------------------------------------------
    |
    | Configuration for storing backups in remote locations
    |
    */
    'remote' => [
        'enabled' => env('BACKUP_REMOTE_ENABLED', false),
        'disk' => env('BACKUP_REMOTE_DISK', 's3'),
        'path' => env('BACKUP_REMOTE_PATH', 'school-backups'),
        'keep_local' => env('BACKUP_KEEP_LOCAL', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Disaster Recovery
    |--------------------------------------------------------------------------
    |
    | Settings for disaster recovery procedures
    |
    */
    'disaster_recovery' => [
        'enabled' => env('BACKUP_DR_ENABLED', true),
        'test_restore_frequency' => env('BACKUP_TEST_RESTORE_FREQUENCY', 'monthly'),
        'offsite_storage' => env('BACKUP_OFFSITE_STORAGE', false),
        'retention_policy' => [
            'daily' => 7,    // Keep daily backups for 7 days
            'weekly' => 4,   // Keep weekly backups for 4 weeks
            'monthly' => 12, // Keep monthly backups for 12 months
            'yearly' => 3,   // Keep yearly backups for 3 years
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring
    |--------------------------------------------------------------------------
    |
    | Health monitoring for the backup system
    |
    */
    'monitoring' => [
        'enabled' => env('BACKUP_MONITORING_ENABLED', true),
        'max_backup_age_hours' => env('BACKUP_MAX_AGE_HOURS', 48),
        'min_backup_size_mb' => env('BACKUP_MIN_SIZE_MB', 1),
        'health_check_url' => env('BACKUP_HEALTH_CHECK_URL', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security
    |--------------------------------------------------------------------------
    |
    | Security settings for backup operations
    |
    */
    'security' => [
        'require_confirmation' => env('BACKUP_REQUIRE_CONFIRMATION', true),
        'log_access' => env('BACKUP_LOG_ACCESS', true),
        'restrict_restore' => env('BACKUP_RESTRICT_RESTORE', true),
        'allowed_restore_roles' => ['super_admin'],
    ],
]; 