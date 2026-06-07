<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Database\Seeders\Concerns\ResolvesMudraUser;
use Mahavirtech\Mudra\Models\FeeType;

class FeeTypeSeeder extends Seeder
{
    use ResolvesMudraUser;

    public function run(): void
    {
        $user = $this->mudraUser();

        $feeTypes = [
            'Admission Fee' => true,
            'Tuition Fee' => true,
            'Exam Fee' => true,
            'Transport Fee' => false,
            'Activity Fee' => false,
            'Library Fee' => false,
        ];

        foreach ($feeTypes as $name => $isMandatory) {
            FeeType::query()->updateOrCreate(
                ['name' => $name],
                [
                    'is_mandatory' => $isMandatory,
                    'user_id' => $user->id,
                ],
            );
        }
    }
}
