<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MudraDatabaseSeeder extends Seeder
{
    /**
     * Seed the Mudra package tables.
     * Creates a default admin user and all reference/demo data.
     */
    public function run(): void
    {
        // Create a default user if none exists
        $userModel = config('auth.providers.users.model', User::class);

        $userModel::query()->updateOrCreate(
            ['email' => 'admin@mudra.test'],
            [
                'name' => 'Mudra Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        $this->call([
            AcademicSessionSeeder::class,
            StandardSeeder::class,
            DivisionSeeder::class,
            FeeSlabSeeder::class,
            FeeTypeSeeder::class,
            ClassFeeStructureSeeder::class,
            // Uncomment for large demo datasets (can take several minutes):
            StudentSeeder::class,
            StudentFeeAssignmentSeeder::class,
            FeePaymentSeeder::class,
        ]);
    }
}
