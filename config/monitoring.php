<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for performance monitoring, alerting, and external
    | monitoring service integrations.
    |
    */

    'enabled' => env('MONITORING_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Metric Collection
    |--------------------------------------------------------------------------
    |
    | Settings for collecting various performance metrics.
    |
    */

    'collection' => [
        'interval' => env('MONITORING_INTERVAL', 60), // seconds
        'enabled_metrics' => [
            'system' => env('MONITORING_SYSTEM_METRICS', true),
            'application' => env('MONITORING_APP_METRICS', true),
            'database' => env('MONITORING_DB_METRICS', true),
            'cache' => env('MONITORING_CACHE_METRICS', true),
            'queue' => env('MONITORING_QUEUE_METRICS', true),
            'web_server' => env('MONITORING_WEB_SERVER_METRICS', true),
            'cdn' => env('MONITORING_CDN_METRICS', true),
        ],
        'retention_days' => env('MONITORING_RETENTION_DAYS', 30),
        'aggregation_interval' => env('MONITORING_AGGREGATION_INTERVAL', 300), // 5 minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Thresholds
    |--------------------------------------------------------------------------
    |
    | Define thresholds for various metrics that trigger alerts.
    |
    */

    'thresholds' => [
        // System metrics
        'cpu_usage' => env('ALERT_CPU_THRESHOLD', 80), // percentage
        'memory_usage' => env('ALERT_MEMORY_THRESHOLD', 85), // percentage
        'disk_usage' => env('ALERT_DISK_THRESHOLD', 90), // percentage
        'load_average' => env('ALERT_LOAD_THRESHOLD', 4.0), // 1-minute load average
        
        // Application metrics
        'response_time' => env('ALERT_RESPONSE_TIME_THRESHOLD', 2000), // milliseconds
        'error_rate' => env('ALERT_ERROR_RATE_THRESHOLD', 5), // percentage
        'requests_per_second' => env('ALERT_RPS_THRESHOLD', 1000),
        'active_sessions' => env('ALERT_SESSIONS_THRESHOLD', 10000),
        
        // Database metrics
        'db_connection_usage' => env('ALERT_DB_CONNECTION_THRESHOLD', 80), // percentage
        'slow_queries' => env('ALERT_SLOW_QUERIES_THRESHOLD', 10), // count per minute
        'db_response_time' => env('ALERT_DB_RESPONSE_TIME_THRESHOLD', 1000), // milliseconds
        'replication_lag' => env('ALERT_REPLICATION_LAG_THRESHOLD', 30), // seconds
        
        // Cache metrics
        'cache_hit_rate' => env('ALERT_CACHE_HIT_RATE_THRESHOLD', 80), // percentage
        'redis_memory_usage' => env('ALERT_REDIS_MEMORY_THRESHOLD', 80), // percentage
        'redis_connection_usage' => env('ALERT_REDIS_CONNECTION_THRESHOLD', 80), // percentage
        
        // Queue metrics
        'pending_jobs' => env('ALERT_PENDING_JOBS_THRESHOLD', 100),
        'failed_jobs' => env('ALERT_FAILED_JOBS_THRESHOLD', 10),
        'job_processing_time' => env('ALERT_JOB_PROCESSING_TIME_THRESHOLD', 300), // seconds
        
        // Web server metrics
        'web_server_connections' => env('ALERT_WEB_SERVER_CONNECTIONS_THRESHOLD', 1000),
        'web_server_response_time' => env('ALERT_WEB_SERVER_RESPONSE_TIME_THRESHOLD', 1000), // milliseconds
        
        // CDN metrics
        'cdn_error_rate' => env('ALERT_CDN_ERROR_RATE_THRESHOLD', 5), // percentage
        'cdn_response_time' => env('ALERT_CDN_RESPONSE_TIME_THRESHOLD', 500), // milliseconds
        'cdn_bandwidth_usage' => env('ALERT_CDN_BANDWIDTH_THRESHOLD', 80), // percentage of limit
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Channels
    |--------------------------------------------------------------------------
    |
    | Configure different channels for sending alerts.
    |
    */

    'alert_channels' => [
        'email' => env('MONITORING_EMAIL_ALERTS', true),
        'slack' => env('MONITORING_SLACK_ALERTS', false),
        'webhook' => env('MONITORING_WEBHOOK_ALERTS', false),
        'sms' => env('MONITORING_SMS_ALERTS', false),
        'log' => env('MONITORING_LOG_ALERTS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Configuration
    |--------------------------------------------------------------------------
    |
    | General alert settings and contact information.
    |
    */

    'alerts' => [
        'throttle_period' => env('ALERT_THROTTLE_PERIOD', 300), // seconds
        'escalation_enabled' => env('ALERT_ESCALATION_ENABLED', true),
        'escalation_time' => env('ALERT_ESCALATION_TIME', 1800), // seconds (30 minutes)
        
        // Email settings
        'email_recipients' => explode(',', env('ALERT_EMAIL_RECIPIENTS', 'admin@example.com')),
        'email_from' => env('ALERT_EMAIL_FROM', 'monitoring@example.com'),
        'email_subject_prefix' => env('ALERT_EMAIL_SUBJECT_PREFIX', '[SMS Alert]'),
        
        // Slack settings
        'slack_webhook_url' => env('ALERT_SLACK_WEBHOOK_URL'),
        'slack_channel' => env('ALERT_SLACK_CHANNEL', '#alerts'),
        'slack_username' => env('ALERT_SLACK_USERNAME', 'SMS Monitor'),
        'slack_icon' => env('ALERT_SLACK_ICON', ':warning:'),
        
        // Webhook settings
        'webhook_url' => env('ALERT_WEBHOOK_URL'),
        'webhook_secret' => env('ALERT_WEBHOOK_SECRET'),
        'webhook_timeout' => env('ALERT_WEBHOOK_TIMEOUT', 10), // seconds
        
        // SMS settings
        'sms_recipients' => explode(',', env('ALERT_SMS_RECIPIENTS', '')),
        'sms_provider' => env('ALERT_SMS_PROVIDER', 'twilio'), // twilio, nexmo, etc.
        'sms_from' => env('ALERT_SMS_FROM', 'SMS Monitor'),
    ],

    /*
    |--------------------------------------------------------------------------
    | External Monitoring Services
    |--------------------------------------------------------------------------
    |
    | Configuration for external monitoring service integrations.
    |
    */

    'external_services' => [
        
        // New Relic
        'newrelic' => [
            'enabled' => env('NEWRELIC_ENABLED', false),
            'license_key' => env('NEWRELIC_LICENSE_KEY'),
            'app_name' => env('NEWRELIC_APP_NAME', 'SMS Application'),
            'api_key' => env('NEWRELIC_API_KEY'),
            'account_id' => env('NEWRELIC_ACCOUNT_ID'),
            'insights_insert_key' => env('NEWRELIC_INSIGHTS_INSERT_KEY'),
        ],
        
        // DataDog
        'datadog' => [
            'enabled' => env('DATADOG_ENABLED', false),
            'api_key' => env('DATADOG_API_KEY'),
            'app_key' => env('DATADOG_APP_KEY'),
            'site' => env('DATADOG_SITE', 'datadoghq.com'),
            'service' => env('DATADOG_SERVICE', 'sms-app'),
            'env' => env('DATADOG_ENV', 'production'),
            'version' => env('DATADOG_VERSION', '1.0.0'),
        ],
        
        // Prometheus
        'prometheus' => [
            'enabled' => env('PROMETHEUS_ENABLED', false),
            'pushgateway_url' => env('PROMETHEUS_PUSHGATEWAY_URL'),
            'job_name' => env('PROMETHEUS_JOB_NAME', 'sms-app'),
            'instance' => env('PROMETHEUS_INSTANCE', gethostname()),
            'namespace' => env('PROMETHEUS_NAMESPACE', 'sms'),
        ],
        
        // Grafana
        'grafana' => [
            'enabled' => env('GRAFANA_ENABLED', false),
            'url' => env('GRAFANA_URL'),
            'api_key' => env('GRAFANA_API_KEY'),
            'dashboard_id' => env('GRAFANA_DASHBOARD_ID'),
        ],
        
        // Custom monitoring service
        'custom' => [
            'enabled' => env('CUSTOM_MONITORING_ENABLED', false),
            'endpoint' => env('CUSTOM_MONITORING_ENDPOINT'),
            'api_key' => env('CUSTOM_MONITORING_API_KEY'),
            'headers' => [
                'Content-Type' => 'application/json',
                'User-Agent' => 'SMS-Monitor/1.0',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Health Check Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for application health checks.
    |
    */

    'health_checks' => [
        'enabled' => env('HEALTH_CHECK_ENABLED', true),
        'endpoint' => env('HEALTH_CHECK_ENDPOINT', '/health'),
        'timeout' => env('HEALTH_CHECK_TIMEOUT', 10), // seconds
        'interval' => env('HEALTH_CHECK_INTERVAL', 60), // seconds
        'max_failures' => env('HEALTH_CHECK_MAX_FAILURES', 3),
        
        'checks' => [
            'database' => env('HEALTH_CHECK_DATABASE', true),
            'cache' => env('HEALTH_CHECK_CACHE', true),
            'queue' => env('HEALTH_CHECK_QUEUE', true),
            'storage' => env('HEALTH_CHECK_STORAGE', true),
            'external_services' => env('HEALTH_CHECK_EXTERNAL_SERVICES', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Profiling
    |--------------------------------------------------------------------------
    |
    | Settings for performance profiling and debugging.
    |
    */

    'profiling' => [
        'enabled' => env('PROFILING_ENABLED', false),
        'sample_rate' => env('PROFILING_SAMPLE_RATE', 0.1), // 10%
        'slow_request_threshold' => env('SLOW_REQUEST_THRESHOLD', 1000), // milliseconds
        'memory_usage_threshold' => env('MEMORY_USAGE_THRESHOLD', 50), // MB
        'query_count_threshold' => env('QUERY_COUNT_THRESHOLD', 50),
        'storage_path' => env('PROFILING_STORAGE_PATH', storage_path('profiling')),
        'retention_days' => env('PROFILING_RETENTION_DAYS', 7),
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Analysis
    |--------------------------------------------------------------------------
    |
    | Settings for log analysis and anomaly detection.
    |
    */

    'log_analysis' => [
        'enabled' => env('LOG_ANALYSIS_ENABLED', true),
        'error_threshold' => env('LOG_ERROR_THRESHOLD', 10), // errors per minute
        'warning_threshold' => env('LOG_WARNING_THRESHOLD', 50), // warnings per minute
        'anomaly_detection' => env('LOG_ANOMALY_DETECTION', true),
        'patterns' => [
            'error_patterns' => [
                'database_connection_failed',
                'redis_connection_failed',
                'external_service_timeout',
                'authentication_failed',
                'authorization_failed',
            ],
            'security_patterns' => [
                'brute_force_attempt',
                'sql_injection_attempt',
                'xss_attempt',
                'csrf_token_mismatch',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting
    |--------------------------------------------------------------------------
    |
    | Settings for generating performance reports.
    |
    */

    'reporting' => [
        'enabled' => env('MONITORING_REPORTING_ENABLED', true),
        'schedule' => [
            'daily' => env('DAILY_REPORTS_ENABLED', true),
            'weekly' => env('WEEKLY_REPORTS_ENABLED', true),
            'monthly' => env('MONTHLY_REPORTS_ENABLED', true),
        ],
        'recipients' => explode(',', env('REPORT_RECIPIENTS', 'admin@example.com')),
        'include_charts' => env('REPORTS_INCLUDE_CHARTS', true),
        'chart_format' => env('REPORTS_CHART_FORMAT', 'png'), // png, svg, pdf
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for the monitoring dashboard.
    |
    */

    'dashboard' => [
        'enabled' => env('MONITORING_DASHBOARD_ENABLED', true),
        'refresh_interval' => env('DASHBOARD_REFRESH_INTERVAL', 30), // seconds
        'max_data_points' => env('DASHBOARD_MAX_DATA_POINTS', 100),
        'chart_types' => [
            'line' => true,
            'bar' => true,
            'pie' => true,
            'gauge' => true,
        ],
        'widgets' => [
            'system_metrics' => env('DASHBOARD_SYSTEM_METRICS', true),
            'application_metrics' => env('DASHBOARD_APP_METRICS', true),
            'database_metrics' => env('DASHBOARD_DB_METRICS', true),
            'cache_metrics' => env('DASHBOARD_CACHE_METRICS', true),
            'queue_metrics' => env('DASHBOARD_QUEUE_METRICS', true),
            'alerts' => env('DASHBOARD_ALERTS', true),
            'logs' => env('DASHBOARD_LOGS', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Monitoring
    |--------------------------------------------------------------------------
    |
    | Settings for security-related monitoring.
    |
    */

    'security' => [
        'enabled' => env('SECURITY_MONITORING_ENABLED', true),
        'failed_login_threshold' => env('SECURITY_FAILED_LOGIN_THRESHOLD', 5),
        'suspicious_activity_threshold' => env('SECURITY_SUSPICIOUS_ACTIVITY_THRESHOLD', 10),
        'ip_whitelist' => explode(',', env('SECURITY_IP_WHITELIST', '')),
        'ip_blacklist' => explode(',', env('SECURITY_IP_BLACKLIST', '')),
        'geo_blocking' => env('SECURITY_GEO_BLOCKING', false),
        'rate_limiting' => [
            'enabled' => env('SECURITY_RATE_LIMITING', true),
            'requests_per_minute' => env('SECURITY_RATE_LIMIT_RPM', 60),
            'burst_limit' => env('SECURITY_RATE_LIMIT_BURST', 10),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for the monitoring API.
    |
    */

    'api' => [
        'enabled' => env('MONITORING_API_ENABLED', true),
        'authentication' => env('MONITORING_API_AUTH', true),
        'rate_limiting' => env('MONITORING_API_RATE_LIMITING', true),
        'cors' => env('MONITORING_API_CORS', true),
        'endpoints' => [
            'metrics' => '/api/monitoring/metrics',
            'alerts' => '/api/monitoring/alerts',
            'health' => '/api/monitoring/health',
            'status' => '/api/monitoring/status',
        ],
    ],
]; 