<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Standard;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $userModel = config('auth.providers.users.model', User::class);
        $user = $userModel::query()->firstOrFail();
        $standards = Standard::query()->orderByRaw('CAST(name AS UNSIGNED) asc')->get();

        foreach ($standards as $standard) {
            foreach (['A', 'B'] as $divisionName) {
                Division::query()->updateOrCreate(
                    ['standard_id' => $standard->id, 'name' => $divisionName],
                    ['user_id' => $user->id],
                );
            }
        }
    }
}
