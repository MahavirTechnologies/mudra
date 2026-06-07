<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class StudentFeeAssignmentSeeder extends Seeder
{
    protected const INSERT_CHUNK_SIZE = 1000;

    public function run(): void
    {
        if (StudentFeeAssignment::query()->exists()) {
            $this->command?->warn('Student fee assignments already exist. Skipping StudentFeeAssignmentSeeder.');

            return;
        }

        $academicSession = AcademicSession::query()->where('status', 'active')->firstOrFail();
        $classFeeStructures = ClassFeeStructure::query()
            ->where('academic_session_id', $academicSession->id)
            ->get()
            ->keyBy('standard_id');

        $records = [];
        $now = now();

        Student::query()
            ->select(['id', 'standard_id'])
            ->where('academic_session_id', $academicSession->id)
            ->orderBy('id')
            ->chunkById(self::INSERT_CHUNK_SIZE, function ($students) use (&$records, $classFeeStructures, $now) {
                foreach ($students as $student) {
                    $classFeeStructure = $classFeeStructures->get($student->standard_id);

                    if (! $classFeeStructure) {
                        continue;
                    }

                    $records[] = [
                        'student_id' => $student->id,
                        'class_fee_structure_id' => $classFeeStructure->id,
                        'discounts' => json_encode(0, JSON_THROW_ON_ERROR),
                        'payment_details' => json_encode([
                            'paid_months' => [],
                            'other_fees' => [],
                        ], JSON_THROW_ON_ERROR),
                        'penalties' => json_encode(0, JSON_THROW_ON_ERROR),
                        'final_amount' => $classFeeStructure->amount,
                        'status' => 'pending',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($records !== []) {
                    DB::table('student_fee_assignments')->insert($records);
                    $records = [];
                }
            });
    }
}
