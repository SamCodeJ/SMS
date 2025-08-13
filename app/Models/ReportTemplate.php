<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ReportTemplate extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'type',
        'fields_config',
        'layout_config',
        'query_config',
        'permissions',
        'is_system_template',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'fields_config' => 'array',
        'layout_config' => 'array',
        'query_config' => 'array',
        'permissions' => 'array',
        'is_system_template' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user who created this template.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all reports using this template.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(CustomReport::class, 'template_id');
    }

    /**
     * Scope for active templates.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for system templates.
     */
    public function scopeSystem(Builder $query): Builder
    {
        return $query->where('is_system_template', true);
    }

    /**
     * Scope for user-created templates.
     */
    public function scopeCustom(Builder $query): Builder
    {
        return $query->where('is_system_template', false);
    }

    /**
     * Scope for templates by category.
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Check if user can use this template.
     */
    public function canBeUsedBy(User $user): bool
    {
        if (empty($this->permissions)) {
            return true;
        }

        $permissions = $this->permissions;

        // Check role-based permissions
        if (isset($permissions['roles']) && $user->role) {
            return in_array($user->role->slug, $permissions['roles']);
        }

        // Check user-specific permissions
        if (isset($permissions['users'])) {
            return in_array($user->id, $permissions['users']);
        }

        // Check if it's a public template
        if (isset($permissions['public']) && $permissions['public']) {
            return true;
        }

        return false;
    }

    /**
     * Get available fields for this template.
     */
    public function getAvailableFields(): array
    {
        return $this->fields_config['fields'] ?? [];
    }

    /**
     * Get default layout configuration.
     */
    public function getDefaultLayout(): array
    {
        return $this->layout_config['default'] ?? [];
    }

    /**
     * Clone this template for a user.
     */
    public function cloneForUser(User $user, string $name = null): self
    {
        $cloned = $this->replicate();
        $cloned->name = $name ?? "Copy of {$this->name}";
        $cloned->type = 'custom';
        $cloned->is_system_template = false;
        $cloned->created_by = $user->id;
        $cloned->save();

        return $cloned;
    }
} 