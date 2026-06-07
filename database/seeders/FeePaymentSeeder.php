<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\FeeType;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class FeePaymentSeeder extends Seeder
{
    protected const ASSIGNMENT_CHUNK_SIZE = 400;

    protected const PAYMENTS_PER_STUDENT = 5;

    public function run(): void
    {
        if (FeePayment::query()->exists()) {
            $this->command?->warn('Fee payments already exist. Skipping FeePaymentSeeder.');

            return;
        }

        $academicSession = AcademicSession::query()->where('status', 'active')->firstOrFail();
        $feeTypeNames = FeeType::query()->pluck('name', 'id')->all();
        $monthKeys = $this->academicMonthKeys($academicSession);
        $userId = DB::table('users')->orderBy('id')->value('id');
        $now = now();
        $structureBlueprints = [];

        StudentFeeAssignment::query()
            ->with([
                'student:id,standard_id',
                'classFeeStructure:id,standard_id,academic_session_id,fee_breakdown,amount',
            ])
            ->orderBy('id')
            ->chunkById(self::ASSIGNMENT_CHUNK_SIZE, function ($assignments) use (
                $academicSession,
                $feeTypeNames,
                $monthKeys,
                $userId,
                $now,
                &$structureBlueprints
            ) {
                $paymentRows = [];
                foreach ($assignments as $assignment) {
                    if (! $assignment->classFeeStructure) {
                        continue;
                    }

                    $structureId = $assignment->classFeeStructure->id;

                    if (! array_key_exists($structureId, $structureBlueprints)) {
                        $structureBlueprints[$structureId] = $this->buildStructureBlueprint(
                            $assignment->classFeeStructure->fee_breakdown ?? [],
                            $feeTypeNames,
                            $monthKeys,
                        );
                    }

                    $blueprint = $structureBlueprints[$structureId];
                    $paymentPlan = $this->paymentPlanForAssignment($assignment->id);
                    $assignmentPaymentDetails = [
                        'paid_months' => [],
                        'other_fees' => [],
                    ];
                    $totalAmountPaid = 0.0;

                    foreach ($paymentPlan as $paymentNumber => $bucket) {
                        $paidMonths = $this->sliceMonthKeys($blueprint['months'], $bucket['month_indexes']);
                        $paidOtherFees = $this->sliceOtherFees($blueprint['other_fees'], $bucket['other_fee_indexes']);
                        $amountPayable = round(
                            (count($paidMonths) * $blueprint['monthly_fee']) + array_sum($paidOtherFees),
                            2,
                        );

                        $paymentRows[] = [
                            'student_fee_assignment_id' => $assignment->id,
                            'amount_payable' => $amountPayable,
                            'discount' => 0,
                            'amount_paid' => $amountPayable,
                            'payment_mode' => $this->paymentModeFor($assignment->id, $paymentNumber),
                            'transaction_reference' => $this->transactionReferenceFor($assignment->id, $paymentNumber),
                            'payment_date' => $this->paymentDateForAnchor($academicSession->start_date, $bucket['date_anchor'])->toDateString(),
                            'penalty_paid' => 0,
                            'payment_details' => json_encode([
                                'paid_months' => $paidMonths,
                                'other_fees' => $paidOtherFees,
                            ], JSON_THROW_ON_ERROR),
                            'status' => 'completed',
                            'user_id' => $userId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        $assignmentPaymentDetails['paid_months'] = array_values(array_unique(array_merge(
                            $assignmentPaymentDetails['paid_months'],
                            $paidMonths,
                        )));
                        $assignmentPaymentDetails['other_fees'] = array_merge(
                            $assignmentPaymentDetails['other_fees'],
                            $paidOtherFees,
                        );
                        $totalAmountPaid += $amountPayable;
                    }

                    DB::table('student_fee_assignments')
                        ->where('id', $assignment->id)
                        ->update([
                            'payment_details' => json_encode($assignmentPaymentDetails, JSON_THROW_ON_ERROR),
                            'discounts' => json_encode(0, JSON_THROW_ON_ERROR),
                            'penalties' => json_encode(0, JSON_THROW_ON_ERROR),
                            'status' => round($totalAmountPaid, 2) >= round((float) $assignment->final_amount, 2) ? 'paid' : 'partial',
                            'updated_at' => $now,
                        ]);
                }

                if ($paymentRows !== []) {
                    DB::table('fee_payments')->insert($paymentRows);
                }
            });
    }

    /**
     * @param  array<int, array<string, mixed>>  $feeBreakdown
     * @param  array<int|string, string>  $feeTypeNames
     * @param  array<int, string>  $monthKeys
     * @return array{
     *     months: array<int, string>,
     *     monthly_fee: float,
     *     other_fees: array<int, array{fee_type: string, fee_amount: float}>
     * }
     */
    protected function buildStructureBlueprint(array $feeBreakdown, array $feeTypeNames, array $monthKeys): array
    {
        $monthlyFee = 0.0;
        $otherFees = [];

        foreach ($feeBreakdown as $item) {
            $frequency = (string) ($item['frequency'] ?? 'yearly');
            $amount = (float) ($item['amount'] ?? 0);

            if ($frequency === 'monthly') {
                $monthlyFee += $amount;

                continue;
            }

            $feeTypeName = (string) ($feeTypeNames[$item['fees_type_id'] ?? null] ?? 'Fee');
            $baseLabel = $this->formatFeeTypeLabel($feeTypeName);

            foreach ($this->buildOtherFeeRows($baseLabel, $amount, $frequency) as $feeRow) {
                $otherFees[] = $feeRow;
            }
        }

        return [
            'months' => $monthKeys,
            'monthly_fee' => $monthlyFee,
            'other_fees' => $otherFees,
        ];
    }

    /**
     * @return array<int, array{month_indexes: array<int, int>, other_fee_indexes: array<int, int>, date_anchor: int}>
     */
    protected function paymentPlanForAssignment(int $assignmentId): array
    {
        if (($assignmentId % 10) < 7) {
            return [
                ['month_indexes' => [0, 1], 'other_fee_indexes' => [0, 7], 'date_anchor' => 1],
                ['month_indexes' => [2, 3], 'other_fee_indexes' => [1, 5], 'date_anchor' => 3],
                ['month_indexes' => [4, 5], 'other_fee_indexes' => [2], 'date_anchor' => 5],
                ['month_indexes' => [6, 7], 'other_fee_indexes' => [3, 6], 'date_anchor' => 7],
                ['month_indexes' => [8, 9, 10, 11], 'other_fee_indexes' => [4], 'date_anchor' => 11],
            ];
        }

        return [
            ['month_indexes' => [0, 1], 'other_fee_indexes' => [0], 'date_anchor' => 1],
            ['month_indexes' => [2, 3], 'other_fee_indexes' => [1], 'date_anchor' => 3],
            ['month_indexes' => [4, 5], 'other_fee_indexes' => [7], 'date_anchor' => 5],
            ['month_indexes' => [6, 7], 'other_fee_indexes' => [5], 'date_anchor' => 7],
            ['month_indexes' => [8, 9], 'other_fee_indexes' => [2], 'date_anchor' => 9],
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function academicMonthKeys(AcademicSession $academicSession): array
    {
        $months = [];
        $current = CarbonImmutable::parse($academicSession->start_date)->startOfMonth();
        $end = CarbonImmutable::parse($academicSession->end_date)->startOfMonth();

        while ($current->lte($end)) {
            $months[] = $current->format('M-y');
            $current = $current->addMonth();
        }

        return $months;
    }

    /**
     * @param  array<int, string>  $months
     * @param  array<int, int>  $indexes
     * @return array<int, string>
     */
    protected function sliceMonthKeys(array $months, array $indexes): array
    {
        return collect($indexes)
            ->map(fn (int $index) => $months[$index] ?? null)
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{fee_type: string, fee_amount: float}>  $otherFees
     * @param  array<int, int>  $indexes
     * @return array<string, float>
     */
    protected function sliceOtherFees(array $otherFees, array $indexes): array
    {
        return collect($indexes)
            ->map(fn (int $index) => $otherFees[$index] ?? null)
            ->filter()
            ->mapWithKeys(fn (array $fee) => [$fee['fee_type'] => $fee['fee_amount']])
            ->all();
    }

    protected function paymentModeFor(int $assignmentId, int $paymentNumber): string
    {
        return match (($assignmentId + $paymentNumber) % 3) {
            0 => 'cash',
            1 => 'upi',
            default => 'bank_transfer',
        };
    }

    protected function transactionReferenceFor(int $assignmentId, int $paymentNumber): ?string
    {
        $paymentMode = $this->paymentModeFor($assignmentId, $paymentNumber);

        if ($paymentMode === 'cash') {
            return null;
        }

        return sprintf('PAY-%06d-%02d', $assignmentId, $paymentNumber + 1);
    }

    protected function paymentDateForAnchor($sessionStartDate, int $dateAnchor): CarbonImmutable
    {
        return CarbonImmutable::parse($sessionStartDate)
            ->startOfMonth()
            ->addMonths($dateAnchor)
            ->addDays(min($dateAnchor + 4, 24));
    }

    protected function formatFeeTypeLabel(string $feeTypeName): string
    {
        return collect(explode(' ', str_replace('_', ' ', $feeTypeName)))
            ->filter()
            ->map(fn (string $word) => ucfirst(strtolower($word)))
            ->implode(' ');
    }

    /**
     * @return array<int, array{fee_type: string, fee_amount: float}>
     */
    protected function buildOtherFeeRows(string $baseLabel, float $amount, string $frequency): array
    {
        $occurrenceCount = match ($frequency) {
            'quarterly', 'quaterly' => 4,
            'half_yearly' => 2,
            default => 1,
        };

        if ($occurrenceCount === 1) {
            return [[
                'fee_type' => $baseLabel,
                'fee_amount' => $amount,
            ]];
        }

        $frequencyLabel = match ($frequency) {
            'quarterly', 'quaterly' => 'Quarterly',
            'half_yearly' => 'Half yearly',
            default => 'Yearly',
        };

        return collect(range(1, $occurrenceCount))
            ->map(fn (int $occurrence): array => [
                'fee_type' => "{$baseLabel} ({$frequencyLabel} {$occurrence}/{$occurrenceCount})",
                'fee_amount' => $amount,
            ])
            ->all();
    }
}
