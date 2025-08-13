<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Message;
use App\Models\Conversation;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'school_id',
        'phone_number',
        'phone',
        'address',
        'is_active',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        // Default values will be added here when columns exist
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role that owns the user (single role relationship).
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the roles that belong to the user (many-to-many relationship).
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
                    ->withTimestamps();
    }

    /**
     * Get the school that owns the user.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the student profile associated with the user.
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the teacher profile associated with the user.
     */
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Get all student-parent relationships where this user is the parent.
     */
    public function parentRelationships(): HasMany
    {
        return $this->hasMany(StudentParent::class, 'parent_id');
    }

    /**
     * Get all students this user is a parent of through StudentParent.
     */
    public function children(): HasManyThrough
    {
        return $this->hasManyThrough(
            Student::class,
            StudentParent::class,
            'parent_id',
            'id',
            'id',
            'student_id'
        );
    }

    /**
     * Get communications sent by this user.
     */
    public function sentCommunications(): HasMany
    {
        return $this->hasMany(Communication::class, 'sender_id');
    }

    /**
     * Get communication acknowledgments by this user.
     */
    public function communicationAcknowledgments(): HasMany
    {
        return $this->hasMany(CommunicationAcknowledgment::class, 'user_id');
    }

    /**
     * Get conversations where this user is a participant.
     */
    public function conversations()
    {
        return Conversation::where('created_by', $this->id)
            ->orWhere('participants', 'LIKE', '%"' . $this->id . '"%');
    }

    /**
     * Get messages sent by this user.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get unread messages for this user.
     * These are messages in conversations where the user is a participant,
     * but excludes messages sent by the user themselves.
     */
    public function unreadMessages()
    {
        return Message::whereHas('conversation', function ($query) {
                $query->where('created_by', $this->id)
                      ->orWhere('participants', 'LIKE', '%"' . $this->id . '"%');
            })
            ->where('sender_id', '!=', $this->id)
            ->where('is_read', false);
    }

    /**
     * Get the user's profile based on their role (polymorphic).
     */
    public function profile(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Check if the user has a specific role.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function hasRole(string $role): bool
    {
        // Check single role first (if role_id exists)
        if ($this->role) {
            if ($this->role->slug === $role) {
                return true;
            }
        }
        
        // Check multiple roles
        return $this->roles()->where('slug', $role)->exists();
    }

    /**
     * Check if the user has any of the given roles.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function hasAnyRole(array $roles): bool
    {
        // Check single role first (if role_id exists)
        if ($this->role) {
            if (in_array($this->role->slug, $roles)) {
                return true;
            }
        }
        
        // Check multiple roles
        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    /**
     * Check if the user is a student.
     */
    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * Check if the user is a teacher.
     */
    public function isTeacher(): bool
    {
        return $this->hasRole('teacher');
    }

    /**
     * Check if the user is a parent.
     */
    public function isParent(): bool
    {
        return $this->hasRole('parent');
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if the user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * Check if the user is a subject teacher.
     */
    public function isSubjectTeacher(): bool
    {
        return $this->hasRole('subject_teacher');
    }

    /**
     * Check if the user is a class teacher.
     */
    public function isClassTeacher(): bool
    {
        return $this->hasRole('class_teacher');
    }

    /**
     * Check if the user has a specific permission.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function hasPermission(string $permission): bool
    {
        // Check single role first (if role_id exists)
        if ($this->role && $this->role->hasPermission($permission)) {
            return true;
        }
        
        // Check multiple roles
        foreach ($this->roles as $role) {
            if ($role->hasPermission($permission)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Check if the user has any of the given permissions.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if the user has all of the given permissions.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if the user can access another user's data.
     * Parents can access their children's data.
     * Teachers can access their students' data.
     * Super admins can access all data.
     */
    public function canAccessUserData(User $targetUser): bool
    {
        // Super admin can access all data
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Users can always access their own data
        if ($this->id === $targetUser->id) {
            return true;
        }

        // Parents can access their children's data
        if ($this->isParent() && $targetUser->isStudent()) {
            return $this->children()->where('students.id', $targetUser->student->id)->exists();
        }

        // Teachers can access their students' data (within same school)
        if (($this->isSubjectTeacher() || $this->isClassTeacher()) && $targetUser->isStudent()) {
            return $this->school_id === $targetUser->school_id;
        }

        return false;
    }

    /**
     * Get the user's full name with title.
     */
    public function getFullNameAttribute(): string
    {
        if (($this->isSubjectTeacher() || $this->isClassTeacher()) && $this->teacher) {
            return "Dr. {$this->name}";
        }
        return $this->name;
    }

    /**
     * Get the user's display name based on role.
     */
    public function getDisplayNameAttribute(): string
    {
        // Use single role if available
        if ($this->role) {
            return match($this->role->slug) {
                'teacher' => "Teacher {$this->name}",
                'student' => "Student {$this->name}",
                'parent' => "Parent {$this->name}",
                'admin' => "Admin {$this->name}",
                default => $this->name,
            };
        }
        
        // Use first role from multiple roles
        $firstRole = $this->roles->first();
        if ($firstRole) {
            return match($firstRole->slug) {
                'teacher' => "Teacher {$this->name}",
                'student' => "Student {$this->name}",
                'parent' => "Parent {$this->name}",
                'admin' => "Admin {$this->name}",
                default => $this->name,
            };
        }
        
        return $this->name;
    }

    /**
     * Scope to filter users by role.
     * Works with both single role (role_id) and multiple roles (roles relationship).
     */
    public function scopeByRole(Builder $query, string $role): Builder
    {
        return $query->where(function ($q) use ($role) {
            // Check single role
            $q->whereHas('role', function ($roleQuery) use ($role) {
                $roleQuery->where('slug', $role);
            })
            // Or check multiple roles
            ->orWhereHas('roles', function ($rolesQuery) use ($role) {
                $rolesQuery->where('slug', $role);
            });
        });
    }

    /**
     * Scope to filter active users.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter users by school.
     */
    public function scopeBySchool(Builder $query, int $schoolId): Builder
    {
        return $query->where('school_id', $schoolId);
    }
}
