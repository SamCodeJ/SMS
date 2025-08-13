<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class StudentParent extends Model
{
    protected $fillable = [
        'student_id',
        'parent_id',
        'relationship',
        'is_primary_contact',
        'can_pick_up',
        'receives_notifications',
        'financial_responsibility',
        'notes',
    ];

    protected $casts = [
        'is_primary_contact' => 'boolean',
        'can_pick_up' => 'boolean',
        'receives_notifications' => 'boolean',
        'financial_responsibility' => 'boolean',
    ];

    /**
     * Get the student that belongs to this parent relationship.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the parent user that belongs to this student relationship.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Scope to get only primary contacts.
     */
    public function scopePrimaryContacts(Builder $query): Builder
    {
        return $query->where('is_primary_contact', true);
    }

    /**
     * Scope to get parents with financial responsibility.
     */
    public function scopeFinanciallyResponsible(Builder $query): Builder
    {
        return $query->where('financial_responsibility', true);
    }

    /**
     * Scope to get parents who can pick up students.
     */
    public function scopeCanPickUp(Builder $query): Builder
    {
        return $query->where('can_pick_up', true);
    }

    /**
     * Scope to get parents who receive notifications.
     */
    public function scopeReceivesNotifications(Builder $query): Builder
    {
        return $query->where('receives_notifications', true);
    }

    /**
     * Accessor for formatted relationship.
     */
    public function getFormattedRelationshipAttribute(): string
    {
        return ucfirst($this->relationship);
    }
} 