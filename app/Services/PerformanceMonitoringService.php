<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;
use Exception;

class PerformanceMonitoringService
{
    protected array $config;
    protected array $metrics;
    protected array $thresholds;
    
    public function __construct()
    {
        $this->config = config('monitoring', []);
        $this->thresholds = $this->config['thresholds'] ?? $this->getDefaultThresholds();
        $this->metrics = [];
    }

    /**
     * Collect all performance metrics.
     */
    public function collectMetrics(): array
    {
        $metrics = [
            'timestamp' => now()->toISOString(),
            'system' => $this->getSystemMetrics(),
            'application' => $this->getApplicationMetrics(),
            'database' => $this->getDatabaseMetrics(),
            'cache' => $this->getCacheMetrics(),
            'queue' => $this->getQueueMetrics(),
            'web_server' => $this->getWebServerMetrics(),
            'cdn' => $this->getCDNMetrics(),
        ];

        // Store metrics for trending
        $this->storeMetrics($metrics);
        
        // Check thresholds and send alerts
        $this->checkThresholds($metrics);
        
        return $metrics;
    }

    /**
     * Get system performance metrics.
     */
    protected function getSystemMetrics(): array
    {
        $metrics = [];
        
        // CPU Usage
        $cpu_usage = $this->getCpuUsage();
        $metrics['cpu_usage'] = $cpu_usage;
        
        // Memory Usage
        $memory_info = $this->getMemoryInfo();
        $metrics['memory_usage'] = $memory_info['used_percentage'];
        $metrics['memory_total'] = $memory_info['total'];
        $metrics['memory_used'] = $memory_info['used'];
        $metrics['memory_free'] = $memory_info['free'];
        
        // Disk Usage
        $disk_info = $this->getDiskInfo();
        $metrics['disk_usage'] = $disk_info['used_percentage'];
        $metrics['disk_total'] = $disk_info['total'];
        $metrics['disk_used'] = $disk_info['used'];
        $metrics['disk_free'] = $disk_info['free'];
        
        // Load Average
        $load_avg = $this->getLoadAverage();
        $metrics['load_1min'] = $load_avg['1min'];
        $metrics['load_5min'] = $load_avg['5min'];
        $metrics['load_15min'] = $load_avg['15min'];
        
        // Network Statistics
        $network_stats = $this->getNetworkStats();
        $metrics['network_in'] = $network_stats['bytes_in'];
        $metrics['network_out'] = $network_stats['bytes_out'];
        
        return $metrics;
    }

    /**
     * Get application-specific metrics.
     */
    protected function getApplicationMetrics(): array
    {
        $metrics = [];
        
        // Response Times
        $response_times = $this->getResponseTimes();
        $metrics['response_time_avg'] = $response_times['avg'];
        $metrics['response_time_95th'] = $response_times['95th'];
        $metrics['response_time_99th'] = $response_times['99th'];
        
        // Request Rates
        $request_rates = $this->getRequestRates();
        $metrics['requests_per_second'] = $request_rates['rps'];
        $metrics['requests_per_minute'] = $request_rates['rpm'];
        
        // Error Rates
        $error_rates = $this->getErrorRates();
        $metrics['error_rate'] = $error_rates['rate'];
        $metrics['error_count'] = $error_rates['count'];
        
        // Active Sessions
        $metrics['active_sessions'] = $this->getActiveSessions();
        
        // Background Jobs
        $job_metrics = $this->getJobMetrics();
        $metrics['pending_jobs'] = $job_metrics['pending'];
        $metrics['failed_jobs'] = $job_metrics['failed'];
        $metrics['completed_jobs'] = $job_metrics['completed'];
        
        // PHP-FPM Statistics
        $php_fpm_stats = $this->getPhpFpmStats();
        $metrics['php_fpm_active_processes'] = $php_fpm_stats['active'];
        $metrics['php_fpm_idle_processes'] = $php_fpm_stats['idle'];
        $metrics['php_fpm_total_processes'] = $php_fpm_stats['total'];
        
        return $metrics;
    }

    /**
     * Get database performance metrics.
     */
    protected function getDatabaseMetrics(): array
    {
        $metrics = [];
        
        try {
            // Query Performance
            $query_stats = $this->getQueryStats();
            $metrics['slow_queries'] = $query_stats['slow_queries'];
            $metrics['avg_query_time'] = $query_stats['avg_time'];
            $metrics['queries_per_second'] = $query_stats['qps'];
            
            // Connection Statistics
            $connection_stats = $this->getConnectionStats();
            $metrics['active_connections'] = $connection_stats['active'];
            $metrics['max_connections'] = $connection_stats['max'];
            $metrics['connection_usage'] = $connection_stats['usage_percentage'];
            
            // Table Statistics
            $table_stats = $this->getTableStats();
            $metrics['table_locks'] = $table_stats['locks'];
            $metrics['innodb_buffer_pool_usage'] = $table_stats['buffer_pool_usage'];
            
            // Replication Status (if applicable)
            if ($this->config['check_replication'] ?? false) {
                $replication_stats = $this->getReplicationStats();
                $metrics['replication_lag'] = $replication_stats['lag'];
                $metrics['replication_status'] = $replication_stats['status'];
            }
            
        } catch (Exception $e) {
            Log::error('Database metrics collection failed', ['error' => $e->getMessage()]);
            $metrics['error'] = 'Failed to collect database metrics';
        }
        
        return $metrics;
    }

    /**
     * Get cache performance metrics.
     */
    protected function getCacheMetrics(): array
    {
        $metrics = [];
        
        try {
            // Redis Statistics
            $redis_stats = $this->getRedisStats();
            $metrics['redis_memory_usage'] = $redis_stats['memory_usage'];
            $metrics['redis_hit_rate'] = $redis_stats['hit_rate'];
            $metrics['redis_operations_per_second'] = $redis_stats['ops_per_sec'];
            $metrics['redis_connected_clients'] = $redis_stats['connected_clients'];
            
            // Cache Hit Rates
            $cache_stats = $this->getCacheStats();
            $metrics['cache_hit_rate'] = $cache_stats['hit_rate'];
            $metrics['cache_miss_rate'] = $cache_stats['miss_rate'];
            
        } catch (Exception $e) {
            Log::error('Cache metrics collection failed', ['error' => $e->getMessage()]);
            $metrics['error'] = 'Failed to collect cache metrics';
        }
        
        return $metrics;
    }

    /**
     * Get queue performance metrics.
     */
    protected function getQueueMetrics(): array
    {
        $metrics = [];
        
        try {
            // Queue Statistics
            $queue_stats = $this->getQueueStats();
            $metrics['pending_jobs'] = $queue_stats['pending'];
            $metrics['failed_jobs'] = $queue_stats['failed'];
            $metrics['job_throughput'] = $queue_stats['throughput'];
            $metrics['avg_processing_time'] = $queue_stats['avg_processing_time'];
            
            // Worker Statistics
            $worker_stats = $this->getWorkerStats();
            $metrics['active_workers'] = $worker_stats['active'];
            $metrics['idle_workers'] = $worker_stats['idle'];
            
        } catch (Exception $e) {
            Log::error('Queue metrics collection failed', ['error' => $e->getMessage()]);
            $metrics['error'] = 'Failed to collect queue metrics';
        }
        
        return $metrics;
    }

    /**
     * Get web server metrics.
     */
    protected function getWebServerMetrics(): array
    {
        $metrics = [];
        
        try {
            // Nginx/Apache Statistics
            $web_server_stats = $this->getWebServerStats();
            $metrics['active_connections'] = $web_server_stats['active_connections'];
            $metrics['requests_per_second'] = $web_server_stats['requests_per_second'];
            $metrics['bytes_per_second'] = $web_server_stats['bytes_per_second'];
            
        } catch (Exception $e) {
            Log::error('Web server metrics collection failed', ['error' => $e->getMessage()]);
            $metrics['error'] = 'Failed to collect web server metrics';
        }
        
        return $metrics;
    }

    /**
     * Get CDN performance metrics.
     */
    protected function getCDNMetrics(): array
    {
        $metrics = [];
        
        try {
            if (config('image.cdn.enabled', false)) {
                $cdn_stats = $this->getCDNStats();
                $metrics['cdn_requests'] = $cdn_stats['requests'];
                $metrics['cdn_bandwidth'] = $cdn_stats['bandwidth'];
                $metrics['cdn_cache_hit_rate'] = $cdn_stats['cache_hit_rate'];
                $metrics['cdn_response_time'] = $cdn_stats['response_time'];
            }
        } catch (Exception $e) {
            Log::error('CDN metrics collection failed', ['error' => $e->getMessage()]);
            $metrics['error'] = 'Failed to collect CDN metrics';
        }
        
        return $metrics;
    }

    /**
     * Store metrics for historical analysis.
     */
    protected function storeMetrics(array $metrics): void
    {
        // Store in Redis with TTL
        $key = 'metrics:' . date('Y-m-d:H:i');
        Redis::setex($key, 3600 * 24 * 7, json_encode($metrics)); // Keep for 7 days
        
        // Store aggregated metrics in database
        $this->storeAggregatedMetrics($metrics);
    }

    /**
     * Store aggregated metrics in database.
     */
    protected function storeAggregatedMetrics(array $metrics): void
    {
        try {
            DB::table('performance_metrics')->insert([
                'timestamp' => now(),
                'cpu_usage' => $metrics['system']['cpu_usage'] ?? null,
                'memory_usage' => $metrics['system']['memory_usage'] ?? null,
                'disk_usage' => $metrics['system']['disk_usage'] ?? null,
                'response_time_avg' => $metrics['application']['response_time_avg'] ?? null,
                'requests_per_second' => $metrics['application']['requests_per_second'] ?? null,
                'error_rate' => $metrics['application']['error_rate'] ?? null,
                'active_sessions' => $metrics['application']['active_sessions'] ?? null,
                'database_connections' => $metrics['database']['active_connections'] ?? null,
                'cache_hit_rate' => $metrics['cache']['cache_hit_rate'] ?? null,
                'pending_jobs' => $metrics['queue']['pending_jobs'] ?? null,
                'created_at' => now(),
            ]);
        } catch (Exception $e) {
            Log::error('Failed to store aggregated metrics', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Check thresholds and trigger alerts.
     */
    protected function checkThresholds(array $metrics): void
    {
        $alerts = [];
        
        // System metrics
        if (($metrics['system']['cpu_usage'] ?? 0) > $this->thresholds['cpu_usage']) {
            $alerts[] = [
                'type' => 'cpu_usage',
                'level' => 'warning',
                'message' => "CPU usage is {$metrics['system']['cpu_usage']}% (threshold: {$this->thresholds['cpu_usage']}%)",
                'value' => $metrics['system']['cpu_usage'],
                'threshold' => $this->thresholds['cpu_usage']
            ];
        }
        
        if (($metrics['system']['memory_usage'] ?? 0) > $this->thresholds['memory_usage']) {
            $alerts[] = [
                'type' => 'memory_usage',
                'level' => 'warning',
                'message' => "Memory usage is {$metrics['system']['memory_usage']}% (threshold: {$this->thresholds['memory_usage']}%)",
                'value' => $metrics['system']['memory_usage'],
                'threshold' => $this->thresholds['memory_usage']
            ];
        }
        
        if (($metrics['system']['disk_usage'] ?? 0) > $this->thresholds['disk_usage']) {
            $alerts[] = [
                'type' => 'disk_usage',
                'level' => 'critical',
                'message' => "Disk usage is {$metrics['system']['disk_usage']}% (threshold: {$this->thresholds['disk_usage']}%)",
                'value' => $metrics['system']['disk_usage'],
                'threshold' => $this->thresholds['disk_usage']
            ];
        }
        
        // Application metrics
        if (($metrics['application']['response_time_avg'] ?? 0) > $this->thresholds['response_time']) {
            $alerts[] = [
                'type' => 'response_time',
                'level' => 'warning',
                'message' => "Average response time is {$metrics['application']['response_time_avg']}ms (threshold: {$this->thresholds['response_time']}ms)",
                'value' => $metrics['application']['response_time_avg'],
                'threshold' => $this->thresholds['response_time']
            ];
        }
        
        if (($metrics['application']['error_rate'] ?? 0) > $this->thresholds['error_rate']) {
            $alerts[] = [
                'type' => 'error_rate',
                'level' => 'critical',
                'message' => "Error rate is {$metrics['application']['error_rate']}% (threshold: {$this->thresholds['error_rate']}%)",
                'value' => $metrics['application']['error_rate'],
                'threshold' => $this->thresholds['error_rate']
            ];
        }
        
        // Database metrics
        if (($metrics['database']['connection_usage'] ?? 0) > $this->thresholds['db_connection_usage']) {
            $alerts[] = [
                'type' => 'db_connection_usage',
                'level' => 'warning',
                'message' => "Database connection usage is {$metrics['database']['connection_usage']}% (threshold: {$this->thresholds['db_connection_usage']}%)",
                'value' => $metrics['database']['connection_usage'],
                'threshold' => $this->thresholds['db_connection_usage']
            ];
        }
        
        // Queue metrics
        if (($metrics['queue']['pending_jobs'] ?? 0) > $this->thresholds['pending_jobs']) {
            $alerts[] = [
                'type' => 'pending_jobs',
                'level' => 'warning',
                'message' => "Pending jobs count is {$metrics['queue']['pending_jobs']} (threshold: {$this->thresholds['pending_jobs']})",
                'value' => $metrics['queue']['pending_jobs'],
                'threshold' => $this->thresholds['pending_jobs']
            ];
        }
        
        // Send alerts
        if (!empty($alerts)) {
            $this->sendAlerts($alerts);
        }
    }

    /**
     * Send alerts to configured channels.
     */
    protected function sendAlerts(array $alerts): void
    {
        foreach ($alerts as $alert) {
            // Prevent alert spam
            if ($this->isAlertThrottled($alert)) {
                continue;
            }
            
            // Send to different channels based on configuration
            $channels = $this->config['alert_channels'] ?? ['log'];
            
            foreach ($channels as $channel) {
                switch ($channel) {
                    case 'email':
                        $this->sendEmailAlert($alert);
                        break;
                    case 'slack':
                        $this->sendSlackAlert($alert);
                        break;
                    case 'webhook':
                        $this->sendWebhookAlert($alert);
                        break;
                    case 'sms':
                        $this->sendSMSAlert($alert);
                        break;
                    case 'log':
                    default:
                        $this->logAlert($alert);
                        break;
                }
            }
            
            // Track alert for throttling
            $this->trackAlert($alert);
        }
    }

    /**
     * Check if alert is throttled.
     */
    protected function isAlertThrottled(array $alert): bool
    {
        $key = "alert_throttle:{$alert['type']}";
        $throttle_period = $this->config['alert_throttle_period'] ?? 300; // 5 minutes
        
        return Cache::has($key);
    }

    /**
     * Track alert for throttling.
     */
    protected function trackAlert(array $alert): void
    {
        $key = "alert_throttle:{$alert['type']}";
        $throttle_period = $this->config['alert_throttle_period'] ?? 300; // 5 minutes
        
        Cache::put($key, true, $throttle_period);
    }

    /**
     * Send email alert.
     */
    protected function sendEmailAlert(array $alert): void
    {
        try {
            $recipients = $this->config['email_recipients'] ?? ['admin@example.com'];
            
            Mail::raw($alert['message'], function ($message) use ($alert, $recipients) {
                $message->to($recipients)
                       ->subject("SMS Alert: {$alert['type']} - {$alert['level']}");
            });
        } catch (Exception $e) {
            Log::error('Failed to send email alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send Slack alert.
     */
    protected function sendSlackAlert(array $alert): void
    {
        try {
            $webhook_url = $this->config['slack_webhook_url'] ?? '';
            
            if (empty($webhook_url)) {
                return;
            }
            
            $color = $alert['level'] === 'critical' ? 'danger' : 'warning';
            
            Http::post($webhook_url, [
                'attachments' => [
                    [
                        'color' => $color,
                        'title' => "SMS Alert: {$alert['type']}",
                        'text' => $alert['message'],
                        'fields' => [
                            [
                                'title' => 'Level',
                                'value' => $alert['level'],
                                'short' => true
                            ],
                            [
                                'title' => 'Value',
                                'value' => $alert['value'],
                                'short' => true
                            ],
                            [
                                'title' => 'Threshold',
                                'value' => $alert['threshold'],
                                'short' => true
                            ]
                        ],
                        'timestamp' => now()->timestamp
                    ]
                ]
            ]);
        } catch (Exception $e) {
            Log::error('Failed to send Slack alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send webhook alert.
     */
    protected function sendWebhookAlert(array $alert): void
    {
        try {
            $webhook_url = $this->config['webhook_url'] ?? '';
            
            if (empty($webhook_url)) {
                return;
            }
            
            Http::post($webhook_url, $alert);
        } catch (Exception $e) {
            Log::error('Failed to send webhook alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send SMS alert.
     */
    protected function sendSMSAlert(array $alert): void
    {
        try {
            // Implement SMS sending logic based on your SMS provider
            // This is a placeholder implementation
            
            $phone_numbers = $this->config['sms_recipients'] ?? [];
            
            foreach ($phone_numbers as $phone) {
                // Send SMS using your SMS service
                // Example: Twilio, Nexmo, etc.
            }
        } catch (Exception $e) {
            Log::error('Failed to send SMS alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Log alert.
     */
    protected function logAlert(array $alert): void
    {
        Log::warning("Performance Alert: {$alert['message']}", $alert);
    }

    // Additional helper methods for collecting specific metrics
    
    protected function getCpuUsage(): float
    {
        $load = sys_getloadavg();
        return $load[0] * 100 / $this->getCpuCores();
    }
    
    protected function getCpuCores(): int
    {
        return (int) shell_exec('nproc') ?: 1;
    }
    
    protected function getMemoryInfo(): array
    {
        $meminfo = file_get_contents('/proc/meminfo');
        preg_match_all('/^(\w+):\s+(\d+)\s+kB$/m', $meminfo, $matches);
        
        $info = array_combine($matches[1], $matches[2]);
        
        $total = $info['MemTotal'] * 1024;
        $free = $info['MemAvailable'] * 1024;
        $used = $total - $free;
        
        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'used_percentage' => ($used / $total) * 100
        ];
    }
    
    protected function getDiskInfo(): array
    {
        $path = base_path();
        $total = disk_total_space($path);
        $free = disk_free_space($path);
        $used = $total - $free;
        
        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'used_percentage' => ($used / $total) * 100
        ];
    }
    
    protected function getLoadAverage(): array
    {
        $load = sys_getloadavg();
        return [
            '1min' => $load[0],
            '5min' => $load[1],
            '15min' => $load[2]
        ];
    }
    
    protected function getNetworkStats(): array
    {
        // Implementation depends on your monitoring needs
        return [
            'bytes_in' => 0,
            'bytes_out' => 0
        ];
    }
    
    protected function getResponseTimes(): array
    {
        // Get from application logs or APM
        return [
            'avg' => 100,
            '95th' => 200,
            '99th' => 500
        ];
    }
    
    protected function getRequestRates(): array
    {
        // Get from web server logs or monitoring
        return [
            'rps' => 10,
            'rpm' => 600
        ];
    }
    
    protected function getErrorRates(): array
    {
        // Get from application logs
        return [
            'rate' => 1.5,
            'count' => 10
        ];
    }
    
    protected function getActiveSessions(): int
    {
        // Get from session storage
        return 100;
    }
    
    protected function getJobMetrics(): array
    {
        // Get from queue system
        return [
            'pending' => 5,
            'failed' => 1,
            'completed' => 100
        ];
    }
    
    protected function getPhpFpmStats(): array
    {
        // Get from PHP-FPM status page
        return [
            'active' => 10,
            'idle' => 5,
            'total' => 15
        ];
    }
    
    protected function getQueryStats(): array
    {
        // Get from database monitoring
        return [
            'slow_queries' => 2,
            'avg_time' => 50,
            'qps' => 100
        ];
    }
    
    protected function getConnectionStats(): array
    {
        // Get from database monitoring
        return [
            'active' => 20,
            'max' => 100,
            'usage_percentage' => 20
        ];
    }
    
    protected function getTableStats(): array
    {
        // Get from database monitoring
        return [
            'locks' => 0,
            'buffer_pool_usage' => 75
        ];
    }
    
    protected function getReplicationStats(): array
    {
        // Get from database replication status
        return [
            'lag' => 0,
            'status' => 'healthy'
        ];
    }
    
    protected function getRedisStats(): array
    {
        try {
            $info = Redis::info();
            return [
                'memory_usage' => $info['used_memory_human'] ?? 0,
                'hit_rate' => 95,
                'ops_per_sec' => 1000,
                'connected_clients' => $info['connected_clients'] ?? 0
            ];
        } catch (Exception $e) {
            return [
                'memory_usage' => 0,
                'hit_rate' => 0,
                'ops_per_sec' => 0,
                'connected_clients' => 0
            ];
        }
    }
    
    protected function getCacheStats(): array
    {
        // Get from cache monitoring
        return [
            'hit_rate' => 95,
            'miss_rate' => 5
        ];
    }
    
    protected function getQueueStats(): array
    {
        // Get from queue monitoring
        return [
            'pending' => 5,
            'failed' => 1,
            'throughput' => 100,
            'avg_processing_time' => 2000
        ];
    }
    
    protected function getWorkerStats(): array
    {
        // Get from worker monitoring
        return [
            'active' => 3,
            'idle' => 2
        ];
    }
    
    protected function getWebServerStats(): array
    {
        // Get from web server status
        return [
            'active_connections' => 50,
            'requests_per_second' => 100,
            'bytes_per_second' => 1024000
        ];
    }
    
    protected function getCDNStats(): array
    {
        // Get from CDN provider API
        return [
            'requests' => 1000,
            'bandwidth' => 10240000,
            'cache_hit_rate' => 95,
            'response_time' => 50
        ];
    }
    
    protected function getDefaultThresholds(): array
    {
        return [
            'cpu_usage' => 80,
            'memory_usage' => 85,
            'disk_usage' => 90,
            'response_time' => 2000,
            'error_rate' => 5,
            'db_connection_usage' => 80,
            'pending_jobs' => 100
        ];
    }
} 