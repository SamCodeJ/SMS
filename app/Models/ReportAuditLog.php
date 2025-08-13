<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAuditLog extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'action',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Get the report this log belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'report_id');
    }

    /**
     * Get the user who performed this action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted action.
     */
    public function getFormattedAction(): string
    {
        return match($this->action) {
            'created' => 'Created',
            'updated' => 'Updated',
            'executed' => 'Executed',
            'shared' => 'Shared',
            'deleted' => 'Deleted',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get action color.
     */
    public function getActionColor(): string
    {
        return match($this->action) {
            'created' => 'success',
            'updated' => 'info',
            'executed' => 'primary',
            'shared' => 'warning',
            'deleted' => 'danger',
            default => 'secondary',
        };
    }
} 