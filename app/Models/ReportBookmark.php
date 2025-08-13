<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportBookmark extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'name',
    ];

    /**
     * Get the report this bookmark belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'report_id');
    }

    /**
     * Get the user who bookmarked this report.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get bookmark name or use report name.
     */
    public function getDisplayName(): string
    {
        return $this->name ?: $this->report->name;
    }
} 