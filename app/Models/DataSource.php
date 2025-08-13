<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DataSource extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'source_identifier',
        'fields_config',
        'relationships',
        'permissions',
        'is_active',
    ];

    protected $casts = [
        'fields_config' => 'array',
        'relationships' => 'array',
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active data sources.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for data sources by type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Get available fields for this data source.
     */
    public function getAvailableFields(): array
    {
        return $this->fields_config['fields'] ?? [];
    }

    /**
     * Get field configuration.
     */
    public function getFieldConfig(string $fieldName): ?array
    {
        $fields = $this->getAvailableFields();
        return $fields[$fieldName] ?? null;
    }

    /**
     * Get relationships for this data source.
     */
    public function getRelationships(): array
    {
        return $this->relationships ?? [];
    }

    /**
     * Check if user can access this data source.
     */
    public function canBeAccessedBy(User $user): bool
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

        return false;
    }

    /**
     * Get sample data from this data source.
     */
    public function getSampleData(int $limit = 10): array
    {
        if ($this->type === 'table') {
            return DB::table($this->source_identifier)->limit($limit)->get()->toArray();
        }

        if ($this->type === 'view') {
            return DB::table($this->source_identifier)->limit($limit)->get()->toArray();
        }

        return [];
    }

    /**
     * Get count of records in this data source.
     */
    public function getRecordCount(): int
    {
        if ($this->type === 'table') {
            return DB::table($this->source_identifier)->count();
        }

        if ($this->type === 'view') {
            return DB::table($this->source_identifier)->count();
        }

        return 0;
    }

    /**
     * Validate data source configuration.
     */
    public function validateConfiguration(): bool
    {
        if ($this->type === 'table') {
            return Schema::hasTable($this->source_identifier);
        }

        if ($this->type === 'view') {
            return Schema::hasTable($this->source_identifier);
        }

        return true;
    }

    /**
     * Get field types from database.
     */
    public function getFieldTypes(): array
    {
        if (!in_array($this->type, ['table', 'view'])) {
            return [];
        }

        $columns = Schema::getColumnListing($this->source_identifier);
        $columnTypes = [];

        foreach ($columns as $column) {
            $columnTypes[$column] = Schema::getColumnType($this->source_identifier, $column);
        }

        return $columnTypes;
    }

    /**
     * Auto-generate field configuration from database.
     */
    public function autoGenerateFieldConfig(): void
    {
        if (!in_array($this->type, ['table', 'view'])) {
            return;
        }

        $columns = Schema::getColumnListing($this->source_identifier);
        $fields = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType($this->source_identifier, $column);
            
            $fields[$column] = [
                'label' => ucwords(str_replace('_', ' ', $column)),
                'type' => $type,
                'sortable' => true,
                'filterable' => true,
                'searchable' => in_array($type, ['string', 'text']),
                'format' => $this->getDefaultFormat($type),
            ];
        }

        $this->fields_config = ['fields' => $fields];
        $this->save();
    }

    /**
     * Get default format for field type.
     */
    protected function getDefaultFormat(string $type): ?string
    {
        return match($type) {
            'date' => 'date',
            'datetime' => 'datetime',
            'time' => 'time',
            'decimal', 'float', 'double' => 'number',
            'boolean' => 'boolean',
            default => null,
        };
    }
} 