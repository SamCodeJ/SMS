<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'academic_term_id' => AcademicTerm::factory(),
            'assessment_type' => $this->faker->randomElement(['quiz', 'assignment', 'midterm', 'final', 'project']),
            'grade_value' => $this->faker->randomFloat(2, 0, 100),
            'grade_letter' => $this->faker->randomElement(['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'F']),
            'points' => $this->faker->randomFloat(2, 0, 4),
            'max_points' => $this->faker->numberBetween(100, 100),
            'weight' => $this->faker->randomFloat(2, 0.1, 1.0),
            'comments' => $this->faker->optional()->paragraph(),
            'graded_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function excellent(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_value' => $this->faker->randomFloat(2, 90, 100),
            'grade_letter' => $this->faker->randomElement(['A+', 'A']),
            'points' => $this->faker->randomFloat(2, 3.5, 4.0),
        ]);
    }

    public function good(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_value' => $this->faker->randomFloat(2, 80, 89),
            'grade_letter' => $this->faker->randomElement(['A-', 'B+', 'B']),
            'points' => $this->faker->randomFloat(2, 3.0, 3.4),
        ]);
    }

    public function average(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_value' => $this->faker->randomFloat(2, 70, 79),
            'grade_letter' => $this->faker->randomElement(['B-', 'C+', 'C']),
            'points' => $this->faker->randomFloat(2, 2.0, 2.9),
        ]);
    }

    public function poor(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade_value' => $this->faker->randomFloat(2, 0, 69),
            'grade_letter' => $this->faker->randomElement(['C-', 'D+', 'D', 'F']),
            'points' => $this->faker->randomFloat(2, 0, 1.9),
        ]);
    }

    public function forStudent(Student $student): static
    {
        return $this->state(fn (array $attributes) => [
            'student_id' => $student->id,
        ]);
    }

    public function forSubject(Subject $subject): static
    {
        return $this->state(fn (array $attributes) => [
            'subject_id' => $subject->id,
        ]);
    }

    public function quiz(): static
    {
        return $this->state(fn (array $attributes) => [
            'assessment_type' => 'quiz',
            'weight' => 0.1,
        ]);
    }

    public function assignment(): static
    {
        return $this->state(fn (array $attributes) => [
            'assessment_type' => 'assignment',
            'weight' => 0.2,
        ]);
    }

    public function midterm(): static
    {
        return $this->state(fn (array $attributes) => [
            'assessment_type' => 'midterm',
            'weight' => 0.3,
        ]);
    }

    public function final(): static
    {
        return $this->state(fn (array $attributes) => [
            'assessment_type' => 'final',
            'weight' => 0.4,
        ]);
    }
} 