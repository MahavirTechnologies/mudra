<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\FeeType;

class FeeTypeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = FeeType::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'is_mandatory' => fake()->boolean(),
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
