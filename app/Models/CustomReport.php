<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CustomReport extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'template_id',
        'created_by',
        'query_builder',
        'fields_selection',
        'filters',
        'grouping',
        'sorting',
        'formatting',
        'layout',
        'permissions',
        'is_public',
        'is_published',
    ];

    protected $casts = [
        'query_builder' => 'array',
        'fields_selection' => 'array',
        'filters' => 'array',
        'grouping' => 'array',
        'sorting' => 'array',
        'formatting' => 'array',
        'layout' => 'array',
        'permissions' => 'array',
        'is_public' => 'boolean',
        'is_published' => 'boolean',
    ];

    /**
     * Get the template this report is based on.
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(ReportTemplate::class, 'template_id');
    }

    /**
     * Get the user who created this report.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all schedules for this report.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(ReportSchedule::class, 'report_id');
    }

    /**
     * Get all executions for this report.
     */
    public function executions(): HasMany
    {
        return $this->hasMany(ReportExecution::class, 'report_id');
    }

    /**
     * Get all shares for this report.
     */
    public function shares(): HasMany
    {
        return $this->hasMany(ReportShare::class, 'report_id');
    }

    /**
     * Get all comments for this report.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(ReportComment::class, 'report_id');
    }

    /**
     * Get all bookmarks for this report.
     */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(ReportBookmark::class, 'report_id');
    }

    /**
     * Get audit logs for this report.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(ReportAuditLog::class, 'report_id');
    }

    /**
     * Scope for published reports.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope for public reports.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for reports by category.
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for reports accessible by current user.
     */
    public function scopeAccessible(Builder $query): Builder
    {
        $user = Auth::user();
        
        if (!$user) {
            return $query->where('is_public', true);
        }

        return $query->where(function ($q) use ($user) {
            $q->where('created_by', $user->id)
              ->orWhere('is_public', true)
              ->orWhereHas('shares', function ($shareQuery) use ($user) {
                  $shareQuery->where('shared_with', $user->id)
                           ->where('is_active', true)
                           ->where(function ($expireQuery) {
                               $expireQuery->whereNull('expires_at')
                                          ->orWhere('expires_at', '>', now());
                           });
              });
        });
    }

    /**
     * Check if user can view this report.
     */
    public function canBeViewedBy(User $user): bool
    {
        if ($this->created_by === $user->id) {
            return true;
        }

        if ($this->is_public) {
            return true;
        }

        // Check if user has specific permissions
        if (!empty($this->permissions)) {
            $permissions = $this->permissions;

            if (isset($permissions['roles']) && $user->role) {
                if (in_array($user->role->slug, $permissions['roles'])) {
                    return true;
                }
            }

            if (isset($permissions['users']) && in_array($user->id, $permissions['users'])) {
                return true;
            }
        }

        // Check if report is shared with user
        return $this->shares()
                    ->where('shared_with', $user->id)
                    ->where('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->exists();
    }

    /**
     * Check if user can edit this report.
     */
    public function canBeEditedBy(User $user): bool
    {
        if ($this->created_by === $user->id) {
            return true;
        }

        return $this->shares()
                    ->where('shared_with', $user->id)
                    ->where('permission_level', 'edit')
                    ->where('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->exists();
    }

    /**
     * Check if user can execute this report.
     */
    public function canBeExecutedBy(User $user): bool
    {
        if (!$this->canBeViewedBy($user)) {
            return false;
        }

        if ($this->created_by === $user->id) {
            return true;
        }

        return $this->shares()
                    ->where('shared_with', $user->id)
                    ->whereIn('permission_level', ['execute', 'edit'])
                    ->where('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->exists();
    }

    /**
     * Get the last execution for this report.
     */
    public function getLastExecution(): ?ReportExecution
    {
        return $this->executions()
                    ->where('status', 'completed')
                    ->orderBy('completed_at', 'desc')
                    ->first();
    }

    /**
     * Get active schedules for this report.
     */
    public function getActiveSchedules()
    {
        return $this->schedules()->where('is_active', true)->get();
    }

    /**
     * Clone this report for a user.
     */
    public function cloneForUser(User $user, string $name = null): self
    {
        $cloned = $this->replicate();
        $cloned->name = $name ?? "Copy of {$this->name}";
        $cloned->created_by = $user->id;
        $cloned->is_public = false;
        $cloned->is_published = false;
        $cloned->permissions = [];
        $cloned->save();

        return $cloned;
    }

    /**
     * Log an audit event for this report.
     */
    public function logAudit(string $action, array $oldValues = null, array $newValues = null): void
    {
        $this->auditLogs()->create([
            'user_id' => Auth::id(),
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
} 