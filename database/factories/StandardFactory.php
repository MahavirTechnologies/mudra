<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\Standard;

class StandardFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Standard::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
