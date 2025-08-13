<?php

namespace Database\Factories;

use App\Models\FeePayment;
use App\Models\Student;
use App\Models\FeeType;
use App\Models\AcademicTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeePaymentFactory extends Factory
{
    protected $model = FeePayment::class;

    public function definition(): array
    {
        $amount = $this->faker->randomFloat(2, 100, 5000);
        $paidAmount = $this->faker->randomFloat(2, 0, $amount);
        
        return [
            'student_id' => Student::factory(),
            'fee_type_id' => FeeType::factory(),
            'academic_term_id' => AcademicTerm::factory(),
            'amount' => $amount,
            'paid_amount' => $paidAmount,
            'balance' => $amount - $paidAmount,
            'payment_method' => $this->faker->randomElement(['cash', 'bank_transfer', 'card', 'cheque', 'online']),
            'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'due_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'receipt_number' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{6}'),
            'status' => $this->faker->randomElement(['pending', 'paid', 'partial', 'overdue']),
            'remarks' => $this->faker->optional()->paragraph(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'paid_amount' => $attributes['amount'],
                'balance' => 0,
                'status' => 'paid',
                'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            ];
        });
    }

    public function pending(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'paid_amount' => 0,
                'balance' => $attributes['amount'],
                'status' => 'pending',
                'payment_date' => null,
            ];
        });
    }

    public function partial(): static
    {
        return $this->state(function (array $attributes) {
            $partialAmount = $attributes['amount'] * 0.5;
            return [
                'paid_amount' => $partialAmount,
                'balance' => $attributes['amount'] - $partialAmount,
                'status' => 'partial',
                'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            ];
        });
    }

    public function overdue(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'paid_amount' => 0,
                'balance' => $attributes['amount'],
                'status' => 'overdue',
                'due_date' => $this->faker->dateTimeBetween('-3 months', '-1 day'),
                'payment_date' => null,
            ];
        });
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'cash',
        ]);
    }

    public function online(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'online',
        ]);
    }

    public function bankTransfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'bank_transfer',
        ]);
    }

    public function forStudent(Student $student): static
    {
        return $this->state(fn (array $attributes) => [
            'student_id' => $student->id,
        ]);
    }

    public function amount(float $amount): static
    {
        return $this->state(fn (array $attributes) => [
            'amount' => $amount,
            'balance' => $amount,
        ]);
    }
} 