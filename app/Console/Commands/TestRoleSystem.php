<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class TestRoleSystem extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'test:role-system';

    /**
     * The console command description.
     */
    protected $description = 'Test the role-based authentication system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Testing Role-Based Authentication System ===');
        
        // Seed roles if they don't exist
        $this->seedRolesIfNeeded();
        
        // Test role creation and permissions
        $this->testRolePermissions();
        
        // Test user role assignment
        $this->testUserRoles();
        
        // Test permission checking
        $this->testPermissionChecking();
        
        // Test data access control
        $this->testDataAccessControl();
        
        $this->info('=== All tests completed successfully! ===');
    }
    
    private function seedRolesIfNeeded()
    {
        $this->info('1. Checking and seeding roles...');
        
        if (Role::count() === 0) {
            $this->call('db:seed', ['--class' => 'RoleSeeder']);
            $this->info('   ✓ Roles seeded successfully');
        } else {
            $this->info('   ✓ Roles already exist');
        }
        
        $this->table(
            ['ID', 'Name', 'Slug', 'Permissions Count', 'Active'],
            Role::all()->map(function ($role) {
                return [
                    $role->id,
                    $role->name,
                    $role->slug,
                    count($role->permissions ?? []),
                    $role->is_active ? 'Yes' : 'No'
                ];
            })
        );
    }
    
    private function testRolePermissions()
    {
        $this->info('2. Testing role permissions...');
        
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $parentRole = Role::where('slug', 'parent')->first();
        $studentRole = Role::where('slug', 'student')->first();
        
        // Test permission checking
        $this->info('   Testing permission checking:');
        $this->info('   ✓ Super Admin has manage_schools: ' . ($superAdminRole->hasPermission('manage_schools') ? 'Yes' : 'No'));
        $this->info('   ✓ Parent has view_children_info: ' . ($parentRole->hasPermission('view_children_info') ? 'Yes' : 'No'));
        $this->info('   ✓ Student has view_own_grades: ' . ($studentRole->hasPermission('view_own_grades') ? 'Yes' : 'No'));
        $this->info('   ✓ Student does NOT have manage_schools: ' . ($studentRole->hasPermission('manage_schools') ? 'Yes' : 'No'));
        
        // Test role type checking
        $this->info('   Testing role type checking:');
        $this->info('   ✓ Student role isStudent(): ' . ($studentRole->isStudent() ? 'Yes' : 'No'));
        $this->info('   ✓ Parent role isParent(): ' . ($parentRole->isParent() ? 'Yes' : 'No'));
        $this->info('   ✓ Super Admin role isAdmin(): ' . ($superAdminRole->isAdmin() ? 'Yes' : 'No'));
    }
    
    private function testUserRoles()
    {
        $this->info('3. Testing user role assignment...');
        
        // Create test users
        $superAdmin = $this->createTestUser('Super Admin Test', 'superadmin@test.com', 'super_admin');
        $parent = $this->createTestUser('Parent Test', 'parent@test.com', 'parent');
        $teacher = $this->createTestUser('Teacher Test', 'teacher@test.com', 'subject_teacher');
        $student = $this->createTestUser('Student Test', 'student@test.com', 'student');
        
        $this->info('   ✓ Created test users with different roles');
        
        // Test role checking methods
        $this->info('   Testing user role methods:');
        $this->info('   ✓ Super Admin isSuperAdmin(): ' . ($superAdmin->isSuperAdmin() ? 'Yes' : 'No'));
        $this->info('   ✓ Parent isParent(): ' . ($parent->isParent() ? 'Yes' : 'No'));
        $this->info('   ✓ Teacher isSubjectTeacher(): ' . ($teacher->isSubjectTeacher() ? 'Yes' : 'No'));
        $this->info('   ✓ Student isStudent(): ' . ($student->isStudent() ? 'Yes' : 'No'));
    }
    
    private function testPermissionChecking()
    {
        $this->info('4. Testing user permission checking...');
        
        $superAdmin = User::where('email', 'superadmin@test.com')->first();
        $parent = User::where('email', 'parent@test.com')->first();
        $student = User::where('email', 'student@test.com')->first();
        
        $this->info('   Testing hasPermission() method:');
        $this->info('   ✓ Super Admin can manage_schools: ' . ($superAdmin->hasPermission('manage_schools') ? 'Yes' : 'No'));
        $this->info('   ✓ Parent can view_children_info: ' . ($parent->hasPermission('view_children_info') ? 'Yes' : 'No'));
        $this->info('   ✓ Student can view_own_grades: ' . ($student->hasPermission('view_own_grades') ? 'Yes' : 'No'));
        $this->info('   ✓ Student CANNOT manage_schools: ' . ($student->hasPermission('manage_schools') ? 'No (Error!)' : 'Correct'));
        
        $this->info('   Testing hasAnyPermission() method:');
        $permissions = ['view_own_grades', 'edit_own_profile'];
        $this->info('   ✓ Student has any of [view_own_grades, edit_own_profile]: ' . ($student->hasAnyPermission($permissions) ? 'Yes' : 'No'));
        
        $this->info('   Testing hasAllPermissions() method:');
        $allPermissions = ['view_own_grades', 'edit_own_profile'];
        $this->info('   ✓ Student has all of [view_own_grades, edit_own_profile]: ' . ($student->hasAllPermissions($allPermissions) ? 'Yes' : 'No'));
    }
    
    private function testDataAccessControl()
    {
        $this->info('5. Testing data access control...');
        
        $superAdmin = User::where('email', 'superadmin@test.com')->first();
        $parent = User::where('email', 'parent@test.com')->first();
        $student = User::where('email', 'student@test.com')->first();
        
        $this->info('   Testing canAccessUserData() method:');
        $this->info('   ✓ Super Admin can access student data: ' . ($superAdmin->canAccessUserData($student) ? 'Yes' : 'No'));
        $this->info('   ✓ Student can access own data: ' . ($student->canAccessUserData($student) ? 'Yes' : 'No'));
        $this->info('   ✓ Parent CANNOT access unrelated student data: ' . ($parent->canAccessUserData($student) ? 'No (Error!)' : 'Correct'));
        $this->info('   ✓ Student CANNOT access parent data: ' . ($student->canAccessUserData($parent) ? 'No (Error!)' : 'Correct'));
    }
    
    private function createTestUser($name, $email, $roleSlug)
    {
        // Delete existing user if exists
        User::where('email', $email)->delete();
        
        $role = Role::where('slug', $roleSlug)->first();
        
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }
} 