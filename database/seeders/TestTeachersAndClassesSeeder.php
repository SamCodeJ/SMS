<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class TestTeachersAndClassesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::first();
        
        if (!$school) {
            $school = School::create([
                'name' => 'Demo High School',
                'address' => '123 Education Street',
                'phone' => '555-0123',
                'email' => 'admin@demo-school.edu',
                'principal_name' => 'Dr. Jane Smith',
                'established_date' => '2000-01-01',
                'status' => 'active',
            ]);
        }

        // Get or create teacher role
        $teacherRole = Role::firstOrCreate(
            ['slug' => 'teacher'],
            ['name' => 'Teacher', 'description' => 'School Teacher']
        );

        // Create sample teachers
        $teachers = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@demo-school.edu',
                'subject_specialty' => 'Mathematics',
                'qualification' => 'M.Sc Mathematics',
            ],
            [
                'name' => 'Emily Johnson',
                'email' => 'emily.johnson@demo-school.edu', 
                'subject_specialty' => 'English',
                'qualification' => 'M.A English Literature',
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@demo-school.edu',
                'subject_specialty' => 'Science',
                'qualification' => 'M.Sc Physics',
            ],
            [
                'name' => 'Sarah Davis',
                'email' => 'sarah.davis@demo-school.edu',
                'subject_specialty' => 'History',
                'qualification' => 'M.A History',
            ],
        ];

        foreach ($teachers as $teacherData) {
            $user = User::firstOrCreate(
                ['email' => $teacherData['email']],
                [
                    'name' => $teacherData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            // Assign teacher role
            if (!$user->roles()->where('slug', 'teacher')->exists()) {
                $user->roles()->attach($teacherRole->id);
            }

            Teacher::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'school_id' => $school->id,
                    'employee_id' => 'EMP' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'qualification' => $teacherData['qualification'],
                    'subject_specialty' => $teacherData['subject_specialty'],
                    'joining_date' => now()->subDays(rand(30, 365)),
                    'salary' => rand(40000, 80000),
                    'employment_status' => 'full_time',
                    'status' => 'active',
                    'experience_years' => rand(2, 15),
                    'is_active' => true,
                ]
            );
        }

        // Create sample classes
        $classes = [
            ['name' => 'Grade 9A', 'section' => 'A', 'grade_level' => 9],
            ['name' => 'Grade 9B', 'section' => 'B', 'grade_level' => 9],
            ['name' => 'Grade 10A', 'section' => 'A', 'grade_level' => 10],
            ['name' => 'Grade 10B', 'section' => 'B', 'grade_level' => 10],
            ['name' => 'Grade 11A', 'section' => 'A', 'grade_level' => 11],
            ['name' => 'Grade 12A', 'section' => 'A', 'grade_level' => 12],
        ];

        foreach ($classes as $classData) {
            SchoolClass::firstOrCreate(
                [
                    'name' => $classData['name'],
                    'school_id' => $school->id
                ],
                [
                    'section' => $classData['section'],
                    'grade_level' => $classData['grade_level'],
                    'academic_year' => date('Y') . '-' . (date('Y') + 1),
                    'capacity' => 30,
                    'status' => 'active',
                ]
            );
        }

        $this->command->info('Sample teachers and classes created successfully!');
        $this->command->info('Teachers: ' . Teacher::count());
        $this->command->info('Classes: ' . SchoolClass::count());
    }
}
