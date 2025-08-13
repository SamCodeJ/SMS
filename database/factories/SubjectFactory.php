<?php

namespace Database\Factories;

use App\Models\Subject;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Mathematics', 'English', 'Science', 'History', 'Geography', 
                'Physics', 'Chemistry', 'Biology', 'Computer Science', 'Art',
                'Music', 'Physical Education', 'Foreign Language', 'Economics', 'Literature'
            ]),
            'code' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'description' => $this->faker->paragraph(),
            'credits' => $this->faker->numberBetween(1, 4),
            'grade_level' => $this->faker->numberBetween(1, 12),
            'department' => $this->faker->randomElement([
                'Mathematics', 'Science', 'Languages', 'Social Studies', 'Arts', 'Physical Education'
            ]),
            'school_id' => School::factory(),
            'is_mandatory' => $this->faker->boolean(70),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function mandatory(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_mandatory' => true,
        ]);
    }

    public function optional(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_mandatory' => false,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function mathematics(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Mathematics',
            'code' => 'MAT101',
            'department' => 'Mathematics',
        ]);
    }

    public function science(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Science',
            'code' => 'SCI101',
            'department' => 'Science',
        ]);
    }

    public function english(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'English',
            'code' => 'ENG101',
            'department' => 'Languages',
        ]);
    }

    public function withSchool(School $school): static
    {
        return $this->state(fn (array $attributes) => [
            'school_id' => $school->id,
        ]);
    }

    public function forGrade(int $grade): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_level' => $grade,
        ]);
    }
} 