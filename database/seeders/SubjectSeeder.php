<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\School;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::first();
        
        if (!$school) {
            $this->command->error('No school found. Please create a school first.');
            return;
        }

        $subjects = [
            [
                'name' => 'Mathematics',
                'code' => 'MATH101',
                'description' => 'Basic Mathematics including Algebra and Geometry',
                'credit_hours' => 4,
                'type' => 'core',
                'status' => 'active',
            ],
            [
                'name' => 'English Literature',
                'code' => 'ENG101',
                'description' => 'English Language and Literature Studies',
                'credit_hours' => 3,
                'type' => 'core',
                'status' => 'active',
            ],
            [
                'name' => 'Physics',
                'code' => 'PHY101',
                'description' => 'Introduction to Physics - Mechanics and Thermodynamics',
                'credit_hours' => 4,
                'type' => 'core',
                'status' => 'active',
            ],
            [
                'name' => 'Chemistry',
                'code' => 'CHEM101',
                'description' => 'Basic Chemistry - Organic and Inorganic',
                'credit_hours' => 4,
                'type' => 'core',
                'status' => 'active',
            ],
            [
                'name' => 'Biology',
                'code' => 'BIO101',
                'description' => 'Life Sciences - Cell Biology and Genetics',
                'credit_hours' => 3,
                'type' => 'core',
                'status' => 'active',
            ],
            [
                'name' => 'History',
                'code' => 'HIST101',
                'description' => 'World History and Civilizations',
                'credit_hours' => 2,
                'type' => 'elective',
                'status' => 'active',
            ],
            [
                'name' => 'Computer Science',
                'code' => 'CS101',
                'description' => 'Introduction to Programming and Computer Systems',
                'credit_hours' => 3,
                'type' => 'elective',
                'status' => 'active',
            ],
            [
                'name' => 'Physical Education',
                'code' => 'PE101',
                'description' => 'Sports and Physical Fitness',
                'credit_hours' => 1,
                'type' => 'elective',
                'status' => 'active',
            ],
        ];

        foreach ($subjects as $subjectData) {
            Subject::updateOrCreate(
                [
                    'code' => $subjectData['code'],
                    'school_id' => $school->id
                ],
                array_merge($subjectData, ['school_id' => $school->id])
            );
        }

        $this->command->info('Sample subjects created successfully!');
    }
}
