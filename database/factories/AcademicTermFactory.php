<?php

namespace Database\Factories;

use App\Models\AcademicTerm;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicTermFactory extends Factory
{
    protected $model = AcademicTerm::class;

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', 'now');
        $endDate = $this->faker->dateTimeBetween($startDate, '+6 months');
        
        return [
            'name' => $this->faker->randomElement(['Fall Term', 'Spring Term', 'Summer Term', 'Winter Term']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'academic_year' => $this->faker->year(),
            'school_id' => School::factory(),
            'is_current' => $this->faker->boolean(30),
            'status' => $this->faker->randomElement(['active', 'inactive', 'completed']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
            'status' => 'active',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => false,
            'status' => 'completed',
        ]);
    }

    public function fall(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Fall Term',
            'start_date' => $this->faker->dateTimeBetween('2024-09-01', '2024-09-15'),
            'end_date' => $this->faker->dateTimeBetween('2024-12-15', '2024-12-31'),
        ]);
    }

    public function spring(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Spring Term',
            'start_date' => $this->faker->dateTimeBetween('2024-01-15', '2024-02-01'),
            'end_date' => $this->faker->dateTimeBetween('2024-05-15', '2024-06-15'),
        ]);
    }
} 