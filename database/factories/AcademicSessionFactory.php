<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\AcademicSession;

class AcademicSessionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AcademicSession::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'start_date' => fake()->date(),
            'end_date' => fake()->date(),
            'status' => fake()->randomElement(['active', 'inactive']),
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
