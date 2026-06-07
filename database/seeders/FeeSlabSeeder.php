<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Models\FeeSlab;

class FeeSlabSeeder extends Seeder
{
    public function run(): void
    {
        $userModel = config('auth.providers.users.model', User::class);
        $user = $userModel::query()->firstOrFail();

        $feeSlabs = [
            'Standard' => 'Standard fee slab used for routine school fees.',
            'Central' => 'Central fee slab used for common institutional fees.',
        ];

        foreach ($feeSlabs as $name => $description) {
            FeeSlab::query()->updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'user_id' => $user->id],
            );
        }
    }
}
