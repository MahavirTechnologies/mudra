<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Filament\Actions\Imports\Models\Import;
use Mahavirtech\Mudra\Filament\Imports\StudentImporter;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StudentImporterTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_defines_expected_import_columns(): void
    {
        $columnNames = collect(StudentImporter::getColumns())
            ->map(fn ($column) => $column->getName())
            ->all();

        $this->assertSame([
            'admission_number',
            'name',
            'dob',
            'standard',
            'division',
            'academicSession',
            'parent_name',
            'parent_contact',
            'address',
            'status',
        ], $columnNames);
    }

    #[Test]
    public function it_resolves_existing_student_by_admission_number(): void
    {
        $setup = $this->createAcademicSetup();
        $existing = Student::factory()->create([
            'admission_number' => 'ADM-1001',
            'standard_id' => $setup['standard']->id,
            'division_id' => $setup['division']->id,
            'academic_session_id' => $setup['session']->id,
            'user_id' => $setup['user']->id,
        ]);

        $import = new Import(['user_id' => $setup['user']->id]);
        $importer = new StudentImporter($import, [], []);

        $dataProperty = new \ReflectionProperty(StudentImporter::class, 'data');
        $dataProperty->setValue($importer, ['admission_number' => 'ADM-1001']);

        $resolved = $importer->resolveRecord();

        $this->assertTrue($resolved->exists);
        $this->assertSame($existing->id, $resolved->id);
    }

    #[Test]
    public function it_builds_completed_notification_body(): void
    {
        $import = new Import([
            'successful_rows' => 2,
            'failed_rows' => 0,
        ]);

        $this->assertStringContainsString(
            'Your student import has completed',
            StudentImporter::getCompletedNotificationBody($import),
        );
    }
}
