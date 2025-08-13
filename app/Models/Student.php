<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'class_id',
        'school_id',
        'admission_number',
        'class',
        'section',
        'date_of_birth',
        'parent_name',
        'parent_id',
        'blood_group',
        'medical_conditions',
        'emergency_contact',
        'enrollment_date',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrollment_date' => 'date',
        'medical_conditions' => 'array',
    ];

    /**
     * Get the user that owns the student.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the class that the student belongs to.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the school that the student belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the primary parent (legacy relationship).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Get all parent relationships for this student.
     */
    public function parentRelationships(): HasMany
    {
        return $this->hasMany(StudentParent::class);
    }

    /**
     * Get all parents through the StudentParent pivot table.
     */
    public function parents(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            StudentParent::class,
            'student_id',
            'id',
            'id',
            'parent_id'
        );
    }

    /**
     * Get the primary contact parent.
     */
    public function primaryContact()
    {
        return $this->parentRelationships()->primaryContacts()->first()?->parent;
    }

    /**
     * Get financially responsible parents.
     */
    public function financiallyResponsibleParents(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            StudentParent::class,
            'student_id',
            'id',
            'id',
            'parent_id'
        )->where('student_parents.financial_responsibility', true);
    }

    /**
     * Get fee payments for this student.
     */
    public function feePayments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    /**
     * Get grades for this student.
     */
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Get communication acknowledgments by this student.
     */
    public function communicationAcknowledgments(): HasMany
    {
        return $this->hasMany(CommunicationAcknowledgment::class, 'user_id', 'user_id');
    }

    /**
     * Check if the student's fees are paid for the current term.
     */
    public function hasPaidFees(?int $academicTermId = null): bool
    {
        $query = $this->feePayments();
        
        if ($academicTermId) {
            $query->where('academic_term_id', $academicTermId);
        } else {
            // Get current term's fees
            $query->whereHas('academicTerm', function ($q) {
                $q->where('is_current', true);
            });
        }

        return $query->where('status', 'paid')->exists();
    }

    /**
     * Get the student's fee balance for a specific term.
     */
    public function getFeeBalance(?int $academicTermId = null): float
    {
        $query = $this->feePayments();
        
        if ($academicTermId) {
            $query->where('academic_term_id', $academicTermId);
        } else {
            $query->whereHas('academicTerm', function ($q) {
                $q->where('is_current', true);
            });
        }

        return $query->sum('balance') ?? 0.0;
    }

    /**
     * Get the student's age.
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    /**
     * Get the student's full name.
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->name;
    }

    /**
     * Get the student's display name with admission number.
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->user->name} ({$this->admission_number})";
    }

    /**
     * Get the student's class name.
     */
    public function getClassNameAttribute(): string
    {
        return $this->schoolClass ? $this->schoolClass->name : $this->class;
    }

    /**
     * Accessor for formatted admission number.
     */
    public function getFormattedAdmissionNumberAttribute(): string
    {
        return strtoupper($this->admission_number);
    }

    /**
     * Mutator for admission number.
     */
    public function setAdmissionNumberAttribute($value): void
    {
        $this->attributes['admission_number'] = strtoupper($value);
    }

    /**
     * Scope to filter students by class.
     */
    public function scopeByClass(Builder $query, int $classId): Builder
    {
        return $query->where('class_id', $classId);
    }

    /**
     * Scope to filter students with paid fees.
     */
    public function scopeWithPaidFees(Builder $query, ?int $academicTermId = null): Builder
    {
        return $query->whereHas('feePayments', function ($q) use ($academicTermId) {
            $q->where('status', 'paid');
            if ($academicTermId) {
                $q->where('academic_term_id', $academicTermId);
            }
        });
    }

    /**
     * Scope to filter students with outstanding fees.
     */
    public function scopeWithOutstandingFees(Builder $query, ?int $academicTermId = null): Builder
    {
        return $query->whereHas('feePayments', function ($q) use ($academicTermId) {
            $q->where('status', '!=', 'paid')
              ->where('balance', '>', 0);
            if ($academicTermId) {
                $q->where('academic_term_id', $academicTermId);
            }
        });
    }

    /**
     * Scope to filter active students.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter students by academic term.
     */
    public function scopeByAcademicTerm(Builder $query, int $termId): Builder
    {
        return $query->whereHas('grades', function ($q) use ($termId) {
            $q->where('academic_term_id', $termId);
        });
    }
} 