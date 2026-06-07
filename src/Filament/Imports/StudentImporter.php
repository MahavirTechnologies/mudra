<?php

namespace Mahavirtech\Mudra\Filament\Imports;

use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Student;

class StudentImporter extends Importer
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('admission_number')
                ->label('Admission Number')
                ->requiredMapping()
                ->rules(['required', 'max:50'])
                ->example('ADM-1001'),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:200'])
                ->example('Aarav Sharma'),
            ImportColumn::make('dob')
                ->label('Date of Birth')
                ->requiredMapping()
                ->rules(['required', 'date'])
                ->example('2015-06-15'),
            ImportColumn::make('standard')
                ->relationship(resolveUsing: 'name')
                ->requiredMapping()
                ->rules(['required'])
                ->example('10')
                ->helperText('Matches the standard by name.'),
            ImportColumn::make('division')
                ->relationship(resolveUsing: function (mixed $state, array $data): ?Division {
                    if (blank($state)) {
                        return null;
                    }

                    return Division::query()
                        ->where('name', $state)
                        ->when(
                            filled($data['standard'] ?? null),
                            fn ($query) => $query->whereHas(
                                'standard',
                                fn ($standardQuery) => $standardQuery->where('name', $data['standard']),
                            ),
                        )
                        ->first();
                })
                ->requiredMapping()
                ->rules(['required'])
                ->example('A')
                ->helperText('Matches the division by name, scoped to the imported standard when available.'),
            ImportColumn::make('academicSession')
                ->label('Academic Session')
                ->relationship(resolveUsing: 'name')
                ->requiredMapping()
                ->rules(['required'])
                ->example('2025-2026')
                ->helperText('Matches the academic session by name.'),
            ImportColumn::make('parent_name')
                ->label('Parent Name')
                ->requiredMapping()
                ->rules(['required', 'max:200'])
                ->example('Rohit Sharma'),
            ImportColumn::make('parent_contact')
                ->label('Parent Contact')
                ->requiredMapping()
                ->rules(['required', 'max:20'])
                ->example('9876543210'),
            ImportColumn::make('address')
                ->rules(['nullable'])
                ->example('123 Main Street'),
            ImportColumn::make('status')
                ->rules(['in:active,inactive,alumni'])
                ->ignoreBlankState()
                ->example('active'),
        ];
    }

    public function resolveRecord(): Student
    {
        return Student::withTrashed()->firstOrNew([
            'admission_number' => $this->data['admission_number'],
        ]);
    }

    protected function beforeCreate(): void
    {
        $this->record->status ??= 'active';
        $this->record->user_id = $this->import->user_id;
    }

    protected function afterSave(): void
    {
        if (method_exists($this->record, 'trashed') && $this->record->trashed()) {
            $this->record->restore();
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your student import has completed and '.Number::format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.Number::format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }
}
