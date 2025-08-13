<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GradingScale;
use App\Models\AssessmentType;
use App\Models\School;

class GradingSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all schools
        $schools = School::all();

        foreach ($schools as $school) {
            // Create default grading scale if it doesn't exist
            if (!GradingScale::where('school_id', $school->id)->where('is_default', true)->exists()) {
                GradingScale::createDefault($school->id);
            }

            // Create assessment types if they don't exist
            AssessmentType::createDefaults($school->id);
        }

        $this->command->info('Grading system seeded successfully!');
    }
} 