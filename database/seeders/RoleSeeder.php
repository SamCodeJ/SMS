<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = config('permissions');
        
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'description' => 'System administrator with full access to all features, school management, and user administration.',
                'permissions' => $permissions['super_admin'],
                'is_active' => true,
            ],
            [
                'name' => 'Parent',
                'slug' => 'parent',
                'description' => 'Parent or guardian with access to their children\'s academic information, grades, and communication with teachers.',
                'permissions' => $permissions['parent'],
                'is_active' => true,
            ],
            [
                'name' => 'Teacher',
                'slug' => 'teacher',
                'description' => 'General teacher with ability to manage grades and communicate with students and parents.',
                'permissions' => $permissions['subject_teacher'],
                'is_active' => true,
            ],
            [
                'name' => 'Subject Teacher',
                'slug' => 'subject_teacher',
                'description' => 'Teacher responsible for specific subjects with ability to manage grades and communicate with students and parents.',
                'permissions' => $permissions['subject_teacher'],
                'is_active' => true,
            ],
            [
                'name' => 'Class Teacher',
                'slug' => 'class_teacher',
                'description' => 'Class teacher with overall responsibility for a class, including student monitoring and comprehensive class management.',
                'permissions' => $permissions['class_teacher'],
                'is_active' => true,
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Student with limited access to their own academic information, grades, and school communications.',
                'permissions' => $permissions['student'],
                'is_active' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }
} 