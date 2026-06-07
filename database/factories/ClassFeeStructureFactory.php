<?php

namespace Mahavirtech\Mudra\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Standard;

class ClassFeeStructureFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ClassFeeStructure::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'standard_id' => Standard::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'amount' => fake()->randomFloat(2, 0, 99999999.99),
            'fee_breakdown' => '{}',
            'user_id' => fn () => Config::get('auth.providers.users.model', User::class)::query()->value('id') ?? 1,
        ];
    }
}
