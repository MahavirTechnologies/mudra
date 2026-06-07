<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Database\Seeders\Concerns\ResolvesMudraUser;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\FeeSlab;
use Mahavirtech\Mudra\Models\FeeType;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Services\ClassFeeStructureService;

class ClassFeeStructureSeeder extends Seeder
{
    use ResolvesMudraUser;

    public function run(): void
    {
        $user = $this->mudraUser();
        $academicSession = AcademicSession::query()->where('status', 'active')->firstOrFail();
        $feeSlabs = FeeSlab::query()->pluck('id', 'name');
        $feeTypes = FeeType::query()->pluck('id', 'name');
        $standards = Standard::query()->orderByRaw('CAST(name AS UNSIGNED) asc')->get();

        foreach ($standards as $standard) {
            $standardNumber = (int) $standard->name;
            $feeBreakdown = $this->feeBreakdownForStandard($standardNumber, $feeSlabs->all(), $feeTypes->all());

            ClassFeeStructure::query()->updateOrCreate(
                [
                    'standard_id' => $standard->id,
                    'academic_session_id' => $academicSession->id,
                ],
                [
                    'fee_breakdown' => $feeBreakdown,
                    'amount' => ClassFeeStructureService::calculateFromFeeBreakdown($feeBreakdown),
                    'user_id' => $user->id,
                ],
            );
        }
    }

    /**
     * @param  array<string, int>  $feeSlabs
     * @param  array<string, int>  $feeTypes
     * @return array<int, array<string, int|string|float>>
     */
    protected function feeBreakdownForStandard(int $standardNumber, array $feeSlabs, array $feeTypes): array
    {
        return [
            [
                'fees_slab_id' => $feeSlabs['Standard'],
                'fees_type_id' => $feeTypes['Tuition Fee'],
                'frequency' => 'monthly',
                'amount' => 900 + ($standardNumber * 175),
            ],
            [
                'fees_slab_id' => $feeSlabs['Central'],
                'fees_type_id' => $feeTypes['Transport Fee'],
                'frequency' => 'monthly',
                'amount' => 250 + ($standardNumber * 45),
            ],
            [
                'fees_slab_id' => $feeSlabs['Standard'],
                'fees_type_id' => $feeTypes['Admission Fee'],
                'frequency' => 'yearly',
                'amount' => 1800 + ($standardNumber * 180),
            ],
            [
                'fees_slab_id' => $feeSlabs['Central'],
                'fees_type_id' => $feeTypes['Exam Fee'],
                'frequency' => 'quaterly',
                'amount' => 450 + ($standardNumber * 90),
            ],
            [
                'fees_slab_id' => $feeSlabs['Standard'],
                'fees_type_id' => $feeTypes['Activity Fee'],
                'frequency' => 'half_yearly',
                'amount' => 600 + ($standardNumber * 85),
            ],
            [
                'fees_slab_id' => $feeSlabs['Central'],
                'fees_type_id' => $feeTypes['Library Fee'],
                'frequency' => 'yearly',
                'amount' => 300 + ($standardNumber * 70),
            ],
        ];
    }
}
