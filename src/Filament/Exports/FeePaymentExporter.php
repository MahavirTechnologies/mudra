<?php

namespace Mahavirtech\Mudra\Filament\Exports;

use DateTimeInterface;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;
use Mahavirtech\Mudra\Models\FeePayment;

class FeePaymentExporter extends Exporter
{
    protected static ?string $model = FeePayment::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('studentFeeAssignment.student.name')
                ->label('Student'),
            ExportColumn::make('studentFeeAssignment.student.admission_number')
                ->label('Admission Number'),
            ExportColumn::make('studentFeeAssignment.classFeeStructure.standard.name')
                ->label('Standard'),
            ExportColumn::make('studentFeeAssignment.classFeeStructure.academicSession.name')
                ->label('Academic Session'),
            ExportColumn::make('amount_payable')
                ->label('Amount Payable'),
            ExportColumn::make('discount')
                ->label('Discount'),
            ExportColumn::make('amount_paid')
                ->label('Amount Paid'),
            ExportColumn::make('penalty_paid')
                ->label('Penalty Paid'),
            ExportColumn::make('payment_mode')
                ->label('Payment Mode')
                ->formatStateUsing(fn (mixed $state): string => match ($state) {
                    'cash' => 'Cash',
                    'bank_transfer' => 'Bank Transfer',
                    'upi' => 'UPI',
                    'other' => 'Other',
                    default => (string) $state,
                }),
            ExportColumn::make('payment_date')
                ->label('Payment Date')
                ->formatStateUsing(fn (mixed $state): string => self::formatDateValue($state, 'Y-m-d')),
            ExportColumn::make('status'),
            ExportColumn::make('user.name')
                ->label('Created By'),
            ExportColumn::make('created_at')
                ->label('Created At')
                ->formatStateUsing(fn (mixed $state): string => self::formatDateValue($state)),
            ExportColumn::make('updated_at')
                ->label('Updated At')
                ->formatStateUsing(fn (mixed $state): string => self::formatDateValue($state)),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your fee payment export has completed and '.Number::format($export->successful_rows).' '.str('row')->plural($export->successful_rows).' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' '.Number::format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to export.';
        }

        return $body;
    }

    protected static function formatDateValue(mixed $state, string $format = 'Y-m-d H:i:s'): string
    {
        if (blank($state)) {
            return '';
        }

        if ($state instanceof DateTimeInterface) {
            return $state->format($format);
        }

        return (string) $state;
    }
}
