<?php

namespace Mahavirtech\Mudra\Filament\Exports;

use DateTimeInterface;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;
use Mahavirtech\Mudra\Models\Student;

class StudentExporter extends Exporter
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('admission_number')
                ->label('Admission Number'),
            ExportColumn::make('name'),
            ExportColumn::make('dob')
                ->label('Date of Birth')
                ->formatStateUsing(fn (mixed $state): string => self::formatDateValue($state, 'Y-m-d')),
            ExportColumn::make('standard.name')
                ->label('Standard'),
            ExportColumn::make('division.name')
                ->label('Division'),
            ExportColumn::make('academicSession.name')
                ->label('Academic Session'),
            ExportColumn::make('parent_name')
                ->label('Parent Name'),
            ExportColumn::make('parent_contact')
                ->label('Parent Contact'),
            ExportColumn::make('address'),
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
        $body = 'Your student export has completed and '.Number::format($export->successful_rows).' '.str('row')->plural($export->successful_rows).' exported.';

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
