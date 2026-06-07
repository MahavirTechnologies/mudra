<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;

class ListFeePayments extends ListRecords
{
    protected static string $resource = FeePaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
