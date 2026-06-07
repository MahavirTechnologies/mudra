<?php

namespace Mahavirtech\Mudra\Services;

use Illuminate\Support\Facades\DB;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class StudentPromotionService
{
    /**
     * @param  array<int, int|string>  $studentIds
     * @return array{promoted: int, skipped_duplicates: array<int, string>, missing_fee_structure: bool}
     */
    public function promote(
        array $studentIds,
        int $toStandardId,
        int $targetDivisionId,
        int $targetAcademicSessionId,
    ): array {
        $studentIds = array_values(array_unique(array_map('intval', $studentIds)));
        $studentIds = array_values(array_filter($studentIds, fn (int $id): bool => $id > 0));

        $division = Division::query()
            ->whereKey($targetDivisionId)
            ->where('standard_id', $toStandardId)
            ->firstOrFail();

        $classFeeStructure = ClassFeeStructure::query()
            ->where('standard_id', $toStandardId)
            ->where('academic_session_id', $targetAcademicSessionId)
            ->first();

        if (! $classFeeStructure) {
            return [
                'promoted' => 0,
                'skipped_duplicates' => [],
                'missing_fee_structure' => true,
            ];
        }

        $skippedDuplicates = [];
        $promoted = 0;

        DB::transaction(function () use (
            $studentIds,
            $toStandardId,
            $division,
            $targetAcademicSessionId,
            $classFeeStructure,
            &$skippedDuplicates,
            &$promoted,
        ): void {
            foreach ($studentIds as $studentId) {
                $student = Student::query()->whereKey($studentId)->first();
                if (! $student) {
                    continue;
                }

                $alreadyAssigned = StudentFeeAssignment::query()
                    ->where('student_id', $studentId)
                    ->where('class_fee_structure_id', $classFeeStructure->id)
                    ->exists();

                if ($alreadyAssigned) {
                    $skippedDuplicates[] = $student->name.' ('.$student->admission_number.')';

                    continue;
                }

                StudentFeeAssignment::query()->create([
                    'student_id' => $studentId,
                    'class_fee_structure_id' => $classFeeStructure->id,
                    'discounts' => [],
                    'payment_details' => [
                        'paid_months' => [],
                        'other_fees' => [],
                    ],
                    'penalties' => [],
                    'final_amount' => $classFeeStructure->amount,
                    'status' => 'pending',
                ]);

                $student->update([
                    'standard_id' => $toStandardId,
                    'division_id' => $division->id,
                    'academic_session_id' => $targetAcademicSessionId,
                ]);

                $promoted++;
            }
        });

        return [
            'promoted' => $promoted,
            'skipped_duplicates' => $skippedDuplicates,
            'missing_fee_structure' => false,
        ];
    }
}
