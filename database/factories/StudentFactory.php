<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Models\Student;

class StudentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Student::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'admission_number' => fake()->regexify('[A-Za-z0-9]{50}'),
            'name' => fake()->name(),
            'dob' => fake()->date(),
            'standard_id' => Standard::factory(),
            'division_id' => Division::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'parent_name' => fake()->regexify('[A-Za-z0-9]{200}'),
            'parent_contact' => fake()->regexify('[A-Za-z0-9]{20}'),
            'address' => fake()->text(),
            'status' => fake()->randomElement(['active', 'inactive', 'alumni']),
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
