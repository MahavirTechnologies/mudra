<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;

class EditFeePayment extends EditRecord
{
    protected static string $resource = FeePaymentResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['student_id'] = $this->record->studentFeeAssignment?->student_id;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
