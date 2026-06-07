<?php

namespace Mahavirtech\Mudra\Console\Commands;

use Illuminate\Console\Command;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class SyncStudentFeeAssignments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mudra:sync-student-fee-assignments';

    protected $description = 'Sync student fee assignments from class fee structures';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $students = Student::select('id', 'academic_session_id', 'standard_id')->get();
        if ($students) {
            foreach ($students as $student) {
                $classFeeStucture = ClassFeeStructure::where('academic_session_id', $student->academic_session_id)->where('standard_id', $student->standard_id)->first();

                if ($classFeeStucture) {
                    $inputData = [
                        'student_id' => $student->id,
                        'class_fee_structure_id' => $classFeeStucture->id,
                        'final_amount' => $classFeeStucture->amount,
                        'status' => 'pending',
                    ];
                    StudentFeeAssignment::insert($inputData);
                }
            }
        }
    }
}
