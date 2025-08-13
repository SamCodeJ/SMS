<?php

namespace Database\Factories;

use App\Models\FeeType;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeeTypeFactory extends Factory
{
    protected $model = FeeType::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Tuition Fee', 'Library Fee', 'Lab Fee', 'Sports Fee', 'Transport Fee', 'Exam Fee']),
            'description' => $this->faker->paragraph(),
            'amount' => $this->faker->randomFloat(2, 100, 5000),
            'is_mandatory' => $this->faker->boolean(70),
            'school_id' => School::factory(),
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

    public function tuition(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Tuition Fee',
            'amount' => $this->faker->randomFloat(2, 2000, 5000),
            'is_mandatory' => true,
        ]);
    }

    public function library(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Library Fee',
            'amount' => $this->faker->randomFloat(2, 100, 500),
        ]);
    }
} 