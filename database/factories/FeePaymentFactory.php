<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class FeePaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = FeePayment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'student_fee_assignment_id' => StudentFeeAssignment::factory(),
            'amount_payable' => fake()->randomFloat(2, 100, 50000),
            'discount' => fake()->randomFloat(2, 0, 500),
            'amount_paid' => fake()->randomFloat(2, 0, 99999999.99),
            'payment_mode' => fake()->randomElement(['cash', 'bank_transfer', 'upi', 'other']),
            'transaction_reference' => fake()->regexify('[A-Za-z0-9]{100}'),
            'payment_date' => fake()->date(),
            'penalty_paid' => fake()->randomFloat(2, 0, 99999999.99),
            'payment_details' => '{}',
            'status' => fake()->randomElement(['pending', 'completed', 'failed']),
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
