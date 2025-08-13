# Role-Based Authentication System for SMS (School Management System)

## Overview

This comprehensive role-based authentication system provides fine-grained access control for a Laravel-based School Management System. The system supports five distinct user roles, each with specific permissions and access levels.

## User Roles and Permissions

### 1. Super Admin
**Full system access and school management**
- Manage schools (create, edit, delete)
- Manage all users across all schools
- Assign and manage roles
- Access system settings and reports
- View financial records
- Complete administrative control

### 2. Parent
**Access to children's information and communication**
- View children's grades, attendance, and timetables
- Access fee payment information
- Communicate with teachers
- Receive school announcements
- View progress reports

### 3. Subject Teacher
**Grade management for specific subjects**
- Manage grades for assigned subjects
- View students in their classes
- Communicate with students and parents
- Create announcements
- Generate subject-specific reports

### 4. Class Teacher
**Overall class management and student monitoring**
- All Subject Teacher permissions
- Comprehensive class management
- Monitor student progress and behavior
- Access attendance management
- View limited financial information
- Coordinate with other teachers

### 5. Student
**Limited access to own information**
- View own grades and attendance
- Access personal timetable
- View fee payment status
- Receive communications from teachers
- Access academic calendar

## Middleware Components

### Core Middleware

1. **CheckRole** - Basic role checking with enhanced security
2. **CheckPermission** - Permission-based access control
3. **CheckMultipleRoles** - Allow access for multiple roles
4. **SuperAdminOnly** - Super admin exclusive access
5. **TeacherOnly** - Any teacher type access
6. **ParentOnly** - Parent exclusive access
7. **StudentOnly** - Student exclusive access

### Usage Examples

```php
// Single role check
Route::middleware('role:super_admin')->group(function () {
    // Super admin only routes
});

// Multiple roles
Route::middleware('roles:class_teacher,subject_teacher')->group(function () {
    // Any teacher can access
});

// Permission-based
Route::middleware('permission:manage_subject_grades')->group(function () {
    // Only users with this permission
});

// Specific role middleware
Route::middleware('super.admin')->group(function () {
    // Super admin only (cleaner syntax)
});
```

## Database Structure

### Roles Table
- `id` - Primary key
- `name` - Human readable role name
- `slug` - URL-friendly identifier
- `description` - Role description
- `permissions` - JSON array of permissions
- `is_active` - Boolean for role status

### Permissions Configuration
Located in `config/permissions.php`, this file defines all available permissions for each role.

## Implementation Guide

### 1. Setting Up Roles
Run the role seeder to create default roles:
```bash
php artisan db:seed --class=RoleSeeder
```

### 2. Assigning Roles to Users
```php
// Assign role to user
$user = User::find(1);
$role = Role::where('slug', 'parent')->first();
$user->role_id = $role->id;
$user->save();
```

### 3. Checking Permissions in Controllers
```php
class GradeController extends Controller
{
    public function store(Request $request)
    {
        // Check if user can manage grades
        if (!auth()->user()->hasPermission('manage_subject_grades')) {
            abort(403, 'Insufficient permissions');
        }
        
        // Continue with grade creation
    }
}
```

### 4. Checking Access to User Data
```php
class StudentController extends Controller
{
    public function show(Student $student)
    {
        $targetUser = $student->user;
        
        // Check if current user can access this student's data
        if (!auth()->user()->canAccessUserData($targetUser)) {
            abort(403, 'Cannot access this student\'s information');
        }
        
        return view('students.show', compact('student'));
    }
}
```

## Route Protection Examples

### Super Admin Routes
```php
Route::middleware('super.admin')->prefix('admin')->group(function () {
    Route::resource('schools', SchoolController::class);
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
});
```

### Teacher Routes
```php
Route::middleware('teacher.only')->prefix('teacher')->group(function () {
    Route::get('dashboard', [TeacherController::class, 'dashboard']);
    
    // Grade management for subject teachers
    Route::middleware('permission:manage_subject_grades')->group(function () {
        Route::resource('grades', GradeController::class);
    });
});
```

### Parent Routes
```php
Route::middleware('parent.only')->prefix('parent')->group(function () {
    Route::middleware('permission:view_children_info')->group(function () {
        Route::get('children/{student}/grades', [ParentController::class, 'childGrades']);
    });
});
```

## Helper Methods

### User Model Methods
```php
// Role checking
$user->hasRole('super_admin');
$user->hasAnyRole(['class_teacher', 'subject_teacher']);

// Permission checking
$user->hasPermission('manage_subject_grades');
$user->hasAnyPermission(['view_grades', 'edit_grades']);
$user->hasAllPermissions(['view_grades', 'edit_grades']);

// Data access checking
$user->canAccessUserData($otherUser);

// Role type checking
$user->isSuperAdmin();
$user->isParent();
$user->isSubjectTeacher();
$user->isClassTeacher();
$user->isStudent();
```

### Role Model Methods
```php
// Permission management
$role->hasPermission('manage_grades');
$role->addPermission('new_permission');
$role->removePermission('old_permission');

// Role type checking
$role->isStudent();
$role->isTeacher();
$role->isParent();
$role->isAdmin();
```

## Blade Template Usage

### Checking Permissions in Views
```blade
@can('manage_subject_grades')
    <a href="{{ route('grades.create') }}" class="btn btn-primary">Add Grade</a>
@endcan

@if(auth()->user()->hasRole('super_admin'))
    <div class="admin-panel">
        <!-- Admin only content -->
    </div>
@endif

@if(auth()->user()->isParent())
    <div class="parent-dashboard">
        <!-- Parent specific content -->
    </div>
@endif
```

## Security Features

### 1. Active User Checking
All middleware checks if the user account is active before granting access.

### 2. Active Role Checking
Verifies that the user's assigned role is currently active.

### 3. Hierarchical Access Control
Parents can only access their children's data, teachers can only access students from their school.

### 4. Permission-Based Actions
Fine-grained permissions control what actions users can perform.

## Testing the System

### 1. Create Test Users
```php
// Create a super admin
$superAdmin = User::create([
    'name' => 'Super Admin',
    'email' => 'admin@school.com',
    'password' => bcrypt('password'),
    'role_id' => Role::where('slug', 'super_admin')->first()->id,
]);

// Create a parent
$parent = User::create([
    'name' => 'John Parent',
    'email' => 'parent@example.com',
    'password' => bcrypt('password'),
    'role_id' => Role::where('slug', 'parent')->first()->id,
]);
```

### 2. Test Route Access
Try accessing different routes with different user types to verify permissions work correctly.

### 3. Test Permission Checking
```php
// In a controller or artisan command
$user = User::find(1);
dump($user->hasPermission('manage_subject_grades'));
dump($user->hasRole('super_admin'));
dump($user->canAccessUserData($otherUser));
```

## Best Practices

1. **Always use middleware for route protection** - Don't rely on controller-level checks alone
2. **Check permissions in controllers** - Add additional permission checks for sensitive operations
3. **Use permission-based checks** - More flexible than role-based checks
4. **Validate data access** - Always verify users can access the data they're requesting
5. **Keep permissions granular** - Smaller, specific permissions are more flexible
6. **Regular permission audits** - Review and update permissions as requirements change

## Extending the System

### Adding New Roles
1. Add the role to `config/permissions.php`
2. Update the `RoleSeeder`
3. Create specific middleware if needed
4. Add helper methods to User/Role models

### Adding New Permissions
1. Add to the appropriate role in `config/permissions.php`
2. Update existing roles if they should inherit the permission
3. Use in route middleware or controller checks

This role-based authentication system provides a solid foundation for secure, scalable access control in your School Management System. 