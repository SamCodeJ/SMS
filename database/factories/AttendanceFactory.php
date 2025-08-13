<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'subject_id' => Subject::factory(),
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'status' => $this->faker->randomElement(['present', 'absent', 'late', 'excused']),
            'check_in_time' => $this->faker->optional()->time(),
            'check_out_time' => $this->faker->optional()->time(),
            'remarks' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function present(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'present',
            'check_in_time' => $this->faker->time('08:00:00', '08:30:00'),
            'check_out_time' => $this->faker->time('15:00:00', '16:00:00'),
        ]);
    }

    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'absent',
            'check_in_time' => null,
            'check_out_time' => null,
        ]);
    }

    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'late',
            'check_in_time' => $this->faker->time('08:30:00', '09:30:00'),
            'check_out_time' => $this->faker->time('15:00:00', '16:00:00'),
        ]);
    }

    public function excused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'excused',
            'remarks' => 'Medical leave',
        ]);
    }
} 