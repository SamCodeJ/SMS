<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\School;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10']),
            'section' => $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'grade_level' => $this->faker->numberBetween(1, 12),
            'capacity' => $this->faker->numberBetween(30, 60),
            'class_teacher_id' => Teacher::factory(),
            'school_id' => School::factory(),
            'academic_year' => $this->faker->year(),
            'description' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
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

    public function withSchool(School $school): static
    {
        return $this->state(fn (array $attributes) => [
            'school_id' => $school->id,
        ]);
    }

    public function withTeacher(Teacher $teacher): static
    {
        return $this->state(fn (array $attributes) => [
            'class_teacher_id' => $teacher->id,
        ]);
    }

    public function grade(int $grade): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_level' => $grade,
            'name' => "Class {$grade}",
        ]);
    }
} 