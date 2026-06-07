<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Filament\Actions\Exports\Models\Export;
use Mahavirtech\Mudra\Filament\Exports\FeePaymentExporter;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FeePaymentExporterTest extends TestCase
{
    #[Test]
    public function it_defines_expected_export_columns(): void
    {
        $columnNames = collect(FeePaymentExporter::getColumns())
            ->map(fn ($column) => $column->getName())
            ->all();

        $this->assertSame([
            'studentFeeAssignment.student.name',
            'studentFeeAssignment.student.admission_number',
            'studentFeeAssignment.classFeeStructure.standard.name',
            'studentFeeAssignment.classFeeStructure.academicSession.name',
            'amount_payable',
            'discount',
            'amount_paid',
            'penalty_paid',
            'payment_mode',
            'payment_date',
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
            'successful_rows' => 5,
            'failed_rows' => 0,
        ]);

        $this->assertStringContainsString(
            'Your fee payment export has completed',
            FeePaymentExporter::getCompletedNotificationBody($export),
        );
        $this->assertStringContainsString('5', FeePaymentExporter::getCompletedNotificationBody($export));
    }
}
