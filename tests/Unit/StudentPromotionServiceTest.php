<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Mahavirtech\Mudra\Models\ClassFeeStructure;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;
use Mahavirtech\Mudra\Services\StudentPromotionService;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StudentPromotionServiceTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_promotes_students_to_a_new_standard_and_session(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $newStandard = Standard::factory()->create(['user_id' => $data['user']->id]);
        $newDivision = Division::factory()->create([
            'standard_id' => $newStandard->id,
            'user_id' => $data['user']->id,
        ]);
        $newSession = $data['session'];

        ClassFeeStructure::factory()->create([
            'standard_id' => $newStandard->id,
            'academic_session_id' => $newSession->id,
            'amount' => 15000,
            'fee_breakdown' => [['frequency' => 'monthly', 'amount' => 1250]],
            'user_id' => $data['user']->id,
        ]);

        $result = app(StudentPromotionService::class)->promote(
            [$data['student']->id],
            $newStandard->id,
            $newDivision->id,
            $newSession->id,
        );

        $this->assertSame(1, $result['promoted']);
        $this->assertFalse($result['missing_fee_structure']);
        $this->assertSame([], $result['skipped_duplicates']);

        $data['student']->refresh();
        $this->assertSame($newStandard->id, $data['student']->standard_id);
        $this->assertSame($newDivision->id, $data['student']->division_id);

        $this->assertTrue(
            StudentFeeAssignment::query()
                ->where('student_id', $data['student']->id)
                ->where('status', 'pending')
                ->exists(),
        );
    }

    #[Test]
    public function it_reports_missing_fee_structure(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $newStandard = Standard::factory()->create(['user_id' => $data['user']->id]);
        $newDivision = Division::factory()->create([
            'standard_id' => $newStandard->id,
            'user_id' => $data['user']->id,
        ]);

        $result = app(StudentPromotionService::class)->promote(
            [$data['student']->id],
            $newStandard->id,
            $newDivision->id,
            $data['session']->id,
        );

        $this->assertSame(0, $result['promoted']);
        $this->assertTrue($result['missing_fee_structure']);
    }
}
