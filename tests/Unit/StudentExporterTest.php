<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Filament\Actions\Exports\Models\Export;
use Mahavirtech\Mudra\Filament\Exports\StudentExporter;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StudentExporterTest extends TestCase
{
    #[Test]
    public function it_defines_expected_export_columns(): void
    {
        $columnNames = collect(StudentExporter::getColumns())
            ->map(fn ($column) => $column->getName())
            ->all();

        $this->assertSame([
            'admission_number',
            'name',
            'dob',
            'standard.name',
            'division.name',
            'academicSession.name',
            'parent_name',
            'parent_contact',
            'address',
            'status',
            'user.name',
            'created_at',
            'updated_at',
        ], $columnNames);
    }

    #[Test]
    public function it_builds_completed_notification_body(): void
    {
        $export = new Export([
            'successful_rows' => 3,
            'failed_rows' => 0,
        ]);

        $this->assertStringContainsString(
            'Your student export has completed',
            StudentExporter::getCompletedNotificationBody($export),
        );
        $this->assertStringContainsString('3', StudentExporter::getCompletedNotificationBody($export));
    }
}
