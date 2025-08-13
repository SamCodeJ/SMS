<?php

namespace App\Services;

use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditService
{
    /**
     * Sensitive fields that should be masked in audit logs.
     */
    protected static array $sensitiveFields = [
        'password',
        'password_confirmation',
        'token',
        'api_key',
        'secret',
        'ssn',
        'social_security_number',
        'credit_card',
        'bank_account',
        'medical_conditions',
        'emergency_contact',
    ];

    /**
     * High-risk event types.
     */
    protected static array $highRiskEvents = [
        'login',
        'logout',
        'password_change',
        'role_change',
        'permission_change',
        'fee_payment',
        'grade_modification',
        'bulk_grade_update',
        'fee_waiver',
        'financial_adjustment',
        'user_deletion',
        'data_export',
        'system_backup',
        'system_restore',
    ];

    /**
     * Critical risk event types.
     */
    protected static array $criticalRiskEvents = [
        'database_access',
        'system_configuration_change',
        'super_admin_action',
        'mass_deletion',
        'system_maintenance',
        'security_breach_attempt',
    ];

    /**
     * Log user authentication events.
     */
    public static function logAuth(string $eventType, ?User $user = null, array $metadata = []): void
    {
        $user = $user ?? Auth::user();
        
        self::log([
            'event_type' => $eventType,
            'user_id' => $user?->id,
            'user_type' => $user?->role?->slug,
            'description' => self::getEventDescription($eventType, null, $metadata),
            'risk_level' => self::determineRiskLevel($eventType),
            'is_sensitive' => true,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Log model changes (create, update, delete).
     */
    public static function logModelEvent(string $eventType, Model $model, array $oldValues = [], array $newValues = [], array $metadata = []): void
    {
        $user = Auth::user();
        
        // Mask sensitive data
        $oldValues = self::maskSensitiveData($oldValues);
        $newValues = self::maskSensitiveData($newValues);
        
        self::log([
            'event_type' => $eventType,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'user_id' => $user?->id,
            'user_type' => $user?->role?->slug,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => self::getEventDescription($eventType, $model, $metadata),
            'risk_level' => self::determineRiskLevel($eventType, $model),
            'is_sensitive' => self::isSensitiveModel($model) || self::containsSensitiveData($oldValues) || self::containsSensitiveData($newValues),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Log data access events.
     */
    public static function logDataAccess(string $resourceType, ?int $resourceId = null, array $metadata = []): void
    {
        $user = Auth::user();
        
        self::log([
            'event_type' => 'data_access',
            'auditable_type' => $resourceType,
            'auditable_id' => $resourceId,
            'user_id' => $user?->id,
            'user_type' => $user?->role?->slug,
            'description' => "Accessed {$resourceType}" . ($resourceId ? " ID: {$resourceId}" : ''),
            'risk_level' => self::determineRiskLevel('data_access'),
            'is_sensitive' => self::isSensitiveResource($resourceType),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Log system events.
     */
    public static function logSystemEvent(string $eventType, string $description, array $metadata = []): void
    {
        $user = Auth::user();
        
        self::log([
            'event_type' => $eventType,
            'user_id' => $user?->id,
            'user_type' => $user?->role?->slug,
            'description' => $description,
            'risk_level' => self::determineRiskLevel($eventType),
            'is_sensitive' => in_array($eventType, ['system_backup', 'system_restore', 'database_maintenance']),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Log security events.
     */
    public static function logSecurityEvent(string $eventType, string $description, array $metadata = []): void
    {
        $user = Auth::user();
        
        self::log([
            'event_type' => $eventType,
            'user_id' => $user?->id,
            'user_type' => $user?->role?->slug,
            'description' => $description,
            'risk_level' => 'critical',
            'is_sensitive' => true,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Core logging method.
     */
    protected static function log(array $data): void
    {
        // Handle console context (no request/session available)
        if (app()->runningInConsole()) {
            $auditData = array_merge($data, [
                'ip_address' => '127.0.0.1', // Console/CLI
                'user_agent' => 'Console/CLI',
                'session_id' => null,
            ]);
        } else {
            $request = request();
            $auditData = array_merge($data, [
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'session_id' => $request?->session()?->getId(),
            ]);
        }

        AuditTrail::createAudit($auditData);
    }

    /**
     * Determine risk level for an event.
     */
    protected static function determineRiskLevel(string $eventType, ?Model $model = null): string
    {
        if (in_array($eventType, self::$criticalRiskEvents)) {
            return 'critical';
        }
        
        if (in_array($eventType, self::$highRiskEvents)) {
            return 'high';
        }
        
        if ($model && self::isSensitiveModel($model)) {
            return 'medium';
        }
        
        return 'low';
    }

    /**
     * Check if model contains sensitive data.
     */
    protected static function isSensitiveModel(Model $model): bool
    {
        $sensitiveModels = [
            'App\Models\User',
            'App\Models\Student',
            'App\Models\FeePayment',
            'App\Models\PaymentTransaction',
            'App\Models\Grade',
            'App\Models\FinancialRecord',
        ];
        
        return in_array(get_class($model), $sensitiveModels);
    }

    /**
     * Check if resource type is sensitive.
     */
    protected static function isSensitiveResource(string $resourceType): bool
    {
        $sensitiveResources = [
            'grades',
            'fee_payments',
            'financial_records',
            'payment_transactions',
            'student_records',
            'user_profiles',
        ];
        
        return in_array($resourceType, $sensitiveResources);
    }

    /**
     * Mask sensitive data in arrays.
     */
    protected static function maskSensitiveData(array $data): array
    {
        $masked = [];
        
        foreach ($data as $key => $value) {
            if (self::isSensitiveField($key)) {
                $masked[$key] = self::maskValue($value);
            } else {
                $masked[$key] = $value;
            }
        }
        
        return $masked;
    }

    /**
     * Check if field is sensitive.
     */
    protected static function isSensitiveField(string $field): bool
    {
        return in_array(strtolower($field), self::$sensitiveFields) ||
               Str::contains(strtolower($field), ['password', 'token', 'secret', 'key']);
    }

    /**
     * Check if data contains sensitive information.
     */
    protected static function containsSensitiveData(array $data): bool
    {
        foreach ($data as $key => $value) {
            if (self::isSensitiveField($key)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Mask sensitive values.
     */
    protected static function maskValue($value): string
    {
        if (is_null($value)) {
            return '[NULL]';
        }
        
        if (is_bool($value)) {
            return $value ? '[TRUE]' : '[FALSE]';
        }
        
        if (is_string($value) && strlen($value) > 0) {
            return '[MASKED]';
        }
        
        return '[MASKED]';
    }

    /**
     * Get event description.
     */
    protected static function getEventDescription(string $eventType, ?Model $model = null, array $metadata = []): string
    {
        $modelName = $model ? class_basename($model) : '';
        
        return match($eventType) {
            'login' => 'User logged in',
            'logout' => 'User logged out',
            'password_change' => 'User changed password',
            'create' => "Created {$modelName}",
            'update' => "Updated {$modelName}",
            'delete' => "Deleted {$modelName}",
            'bulk_update' => "Bulk updated {$modelName}",
            'data_access' => "Accessed {$modelName} data",
            'fee_payment' => 'Fee payment processed',
            'grade_modification' => 'Grade modified',
            'role_change' => 'User role changed',
            'permission_change' => 'User permissions changed',
            'system_backup' => 'System backup performed',
            'system_restore' => 'System restore performed',
            'data_export' => 'Data exported',
            'security_breach_attempt' => 'Security breach attempt detected',
            default => ucfirst(str_replace('_', ' ', $eventType)),
        };
    }

    /**
     * Get audit statistics.
     */
    public static function getAuditStats(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        return [
            'total_events' => AuditTrail::where('created_at', '>=', $startDate)->count(),
            'high_risk_events' => AuditTrail::highRisk()->where('created_at', '>=', $startDate)->count(),
            'sensitive_events' => AuditTrail::sensitive()->where('created_at', '>=', $startDate)->count(),
            'unique_users' => AuditTrail::where('created_at', '>=', $startDate)->distinct('user_id')->count(),
            'top_events' => AuditTrail::where('created_at', '>=', $startDate)
                ->selectRaw('event_type, count(*) as count')
                ->groupBy('event_type')
                ->orderByDesc('count')
                ->limit(10)
                ->get()
                ->toArray(),
        ];
    }
} 