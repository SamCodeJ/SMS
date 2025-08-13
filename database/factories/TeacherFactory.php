<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'date_of_birth' => $this->faker->date('Y-m-d', '1990-01-01'),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'employee_id' => $this->faker->unique()->regexify('[A-Z]{2}[0-9]{6}'),
            'joining_date' => $this->faker->date(),
            'qualification' => $this->faker->randomElement(['B.Ed', 'M.Ed', 'PhD', 'Masters', 'Bachelors']),
            'specialization' => $this->faker->randomElement(['Mathematics', 'Science', 'English', 'History', 'Geography']),
            'experience_years' => $this->faker->numberBetween(0, 30),
            'salary' => $this->faker->numberBetween(30000, 100000),
            'address' => $this->faker->address(),
            'emergency_contact' => $this->faker->phoneNumber(),
            'blood_group' => $this->faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'school_id' => School::factory(),
            'status' => $this->faker->randomElement(['active', 'inactive', 'resigned', 'terminated']),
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

    public function experienced(): static
    {
        return $this->state(fn (array $attributes) => [
            'experience_years' => $this->faker->numberBetween(5, 20),
        ]);
    }

    public function fresher(): static
    {
        return $this->state(fn (array $attributes) => [
            'experience_years' => $this->faker->numberBetween(0, 2),
        ]);
    }
} 