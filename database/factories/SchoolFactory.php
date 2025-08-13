<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolFactory extends Factory
{
    protected $model = School::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' School',
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'established_date' => $this->faker->date(),
            'principal_name' => $this->faker->name(),
            'registration_number' => $this->faker->unique()->regexify('[A-Z]{2}[0-9]{6}'),
            'website' => $this->faker->optional()->url(),
            'description' => $this->faker->optional()->paragraph(),
            'logo' => $this->faker->optional()->imageUrl(200, 200),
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

    public function withLogo(): static
    {
        return $this->state(fn (array $attributes) => [
            'logo' => $this->faker->imageUrl(200, 200),
        ]);
    }
} 