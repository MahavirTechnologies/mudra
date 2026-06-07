<?php

namespace Mahavirtech\Mudra\Tests\Concerns;

use App\Models\User;
use Filament\Facades\Filament;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

trait CreatesMudraTestData
{
    protected function createUser(): User
    {
        return User::factory()->create();
    }

    protected function actingAsMudraUser(): User
    {
        $user = $this->createUser();
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return $user;
    }

    /**
     * @return array{user: User, session: AcademicSession, standard: Standard, division: Division}
     */
    protected function createAcademicSetup(): array
    {
        $user = $this->createUser();
        $session = AcademicSession::factory()->create(['status' => 'active']);
        $standard = Standard::factory()->create(['user_id' => $user->id]);
        $division = Division::factory()->create([
            'standard_id' => $standard->id,
            'user_id' => $user->id,
        ]);

        return compact('user', 'session', 'standard', 'division');
    }

    /**
     * @return array{
     *     user: User,
     *     session: AcademicSession,
     *     standard: Standard,
     *     division: Division,
     *     student: Student,
     *     classFeeStructure: ClassFeeStructure,
     *     assignment: StudentFeeAssignment
     * }
     */
    protected function createStudentWithFeeAssignment(array $overrides = []): array
    {
        $setup = $this->createAcademicSetup();

        $classFeeStructure = ClassFeeStructure::factory()->create([
            'standard_id' => $setup['standard']->id,
            'academic_session_id' => $setup['session']->id,
            'amount' => $overrides['final_amount'] ?? 12000,
            'fee_breakdown' => $overrides['fee_breakdown'] ?? [
                ['frequency' => 'monthly', 'amount' => 1000],
            ],
            'user_id' => $setup['user']->id,
        ]);

        $student = Student::factory()->create([
            'standard_id' => $setup['standard']->id,
            'division_id' => $setup['division']->id,
            'academic_session_id' => $setup['session']->id,
            'user_id' => $setup['user']->id,
            ...($overrides['student'] ?? []),
        ]);

        $assignment = StudentFeeAssignment::factory()->create([
            'student_id' => $student->id,
            'class_fee_structure_id' => $classFeeStructure->id,
            'final_amount' => $overrides['final_amount'] ?? 12000,
            'payment_details' => $overrides['payment_details'] ?? [
                'paid_months' => [],
                'other_fees' => [],
            ],
            'status' => $overrides['assignment_status'] ?? 'pending',
        ]);

        return [
            ...$setup,
            'student' => $student,
            'classFeeStructure' => $classFeeStructure,
            'assignment' => $assignment,
        ];
    }

    protected function createFeePayment(
        StudentFeeAssignment $assignment,
        User $user,
        array $overrides = [],
    ): FeePayment {
        return FeePayment::factory()->create([
            'student_fee_assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'status' => 'completed',
            'payment_details' => [
                'paid_months' => ['Jan-26'],
                'other_fees' => [],
            ],
            ...$overrides,
        ]);
    }
}
