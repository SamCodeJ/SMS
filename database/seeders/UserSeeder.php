<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have roles and a school
        $this->ensureRequiredData();

        // Get roles
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $teacherRole = Role::where('slug', 'subject_teacher')->first();
        $studentRole = Role::where('slug', 'student')->first();
        $parentRole = Role::where('slug', 'parent')->first();

        // Get or create a school
        $school = School::first();
        if (!$school) {
            $school = School::create([
                'name' => 'Demo School',
                'code' => 'DEMO001',
                'address' => '123 Demo Street',
                'phone' => '555-0123',
                'email' => 'info@demoschool.com'
            ]);
        }

        // Create Super Admin
        if ($superAdminRole) {
            $admin = User::updateOrCreate(
                ['email' => 'admin@school.com'],
                [
                    'name' => 'System Administrator',
                    'password' => Hash::make('password'),
                    'role_id' => $superAdminRole->id,
                    'school_id' => $school->id,
                ]
            );
            $this->command->info('Super Admin created: admin@school.com / password');
        }

        // Create Teacher
        if ($teacherRole) {
            $teacher = User::updateOrCreate(
                ['email' => 'teacher@school.com'],
                [
                    'name' => 'John Teacher',
                    'password' => Hash::make('password'),
                    'role_id' => $teacherRole->id,
                    'school_id' => $school->id,
                ]
            );

            // Create teacher profile if it doesn't exist
            if (!$teacher->teacher) {
                Teacher::create([
                    'user_id' => $teacher->id,
                    'school_id' => $school->id,
                    'employee_id' => 'T001',
                    'qualification' => 'Bachelor of Education',
                    'subject_specialty' => 'Mathematics',
                    'specializations' => 'Mathematics',
                    'joining_date' => now(),
                ]);
            }

            $this->command->info('Teacher created: teacher@school.com / password');
        }

        // Create Student
        if ($studentRole) {
            $student = User::updateOrCreate(
                ['email' => 'student@school.com'],
                [
                    'name' => 'Jane Student',
                    'password' => Hash::make('password'),
                    'role_id' => $studentRole->id,
                    'school_id' => $school->id,
                ]
            );

            // Create student profile if it doesn't exist
            if (!$student->student) {
                Student::create([
                    'user_id' => $student->id,
                    'admission_number' => 'S001',
                    'class' => 'Grade 10',
                    'section' => 'A',
                    'parent_name' => 'Mary Parent',
                    'date_of_birth' => '2005-01-15',
                    'enrollment_date' => now(),
                ]);
            }

            $this->command->info('Student created: student@school.com / password');
        }

        // Create Parent
        if ($parentRole) {
            $parent = User::updateOrCreate(
                ['email' => 'parent@school.com'],
                [
                    'name' => 'Mary Parent',
                    'password' => Hash::make('password'),
                    'role_id' => $parentRole->id,
                    'school_id' => $school->id,
                ]
            );

            $this->command->info('Parent created: parent@school.com / password');
        }

        $this->command->info('All default users created successfully!');
        $this->command->info('Default password for all users: password');
    }

    /**
     * Ensure we have the required data (roles and school).
     */
    private function ensureRequiredData(): void
    {
        // Run role seeder if no roles exist
        if (Role::count() === 0) {
            $this->call(RoleSeeder::class);
        }

        // Create a school if none exists
        if (School::count() === 0) {
            School::create([
                'name' => 'Demo School',
                'code' => 'DEMO001',
                'address' => '123 Demo Street',
                'phone' => '555-0123',
                'email' => 'info@demoschool.com'
            ]);
        }
    }
} 