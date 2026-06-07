<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Models\Standard;

class StandardSeeder extends Seeder
{
    public function run(): void
    {
        $userModel = config('auth.providers.users.model', User::class);
        $user = $userModel::query()->firstOrFail();

        foreach (range(1, 10) as $standardNumber) {
            Standard::query()->updateOrCreate(
                ['name' => (string) $standardNumber],
                ['user_id' => $user->id],
            );
        }
    }
}
