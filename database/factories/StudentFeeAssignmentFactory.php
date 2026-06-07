<?php

namespace Mahavirtech\Mudra\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class StudentFeeAssignmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StudentFeeAssignment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_fee_structure_id' => ClassFeeStructure::factory(),
            'discounts' => '{}',
            'payment_details' => '{}',
            'penalties' => '{}',
            'final_amount' => fake()->randomFloat(2, 0, 99999999.99),
            'status' => fake()->randomElement(['pending', 'paid', 'partial']),
        ];
    }
}
