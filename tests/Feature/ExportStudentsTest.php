<?php

namespace Mahavirtech\Mudra\Tests\Feature;

use Livewire\Livewire;
use Mahavirtech\Mudra\Filament\Resources\Students\Pages\ListStudents;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ExportStudentsTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function students_table_lists_records_and_exposes_export_action(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $this->actingAsMudraUser();

        Livewire::test(ListStudents::class)
            ->assertCanSeeTableRecords([$data['student']])
            ->assertTableActionExists('export');
    }

    #[Test]
    public function students_can_be_exported_as_a_queryable_dataset(): void
    {
        $data = $this->createStudentWithFeeAssignment([
            'student' => [
                'admission_number' => 'ADM-EXPORT-01',
                'name' => 'Export Test Student',
            ],
        ]);

        $exportableStudents = Student::query()
            ->with(['standard', 'division', 'academicSession', 'user'])
            ->whereKey($data['student']->id)
            ->get();

        $this->assertCount(1, $exportableStudents);
        $this->assertSame('ADM-EXPORT-01', $exportableStudents->first()->admission_number);
        $this->assertSame('Export Test Student', $exportableStudents->first()->name);
        $this->assertSame($data['standard']->name, $exportableStudents->first()->standard->name);
    }
}
