<?php

namespace Mahavirtech\Mudra\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Mahavirtech\Mudra\Models\FeeDueReminder;
use Mahavirtech\Mudra\Models\Student;

class FeeDueReminderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = FeeDueReminder::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'due_date' => fake()->date(),
            'status' => fake()->randomElement(['pending', 'sent', 'failed']),
            'notification_mode' => fake()->randomElement(['WhatsApp', 'SMS', 'Email']),
        ];
    }
}
