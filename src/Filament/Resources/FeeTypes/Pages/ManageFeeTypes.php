<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeTypes\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Mahavirtech\Mudra\Filament\Resources\FeeTypes\FeeTypeResource;

class ManageFeeTypes extends ManageRecords
{
    protected static string $resource = FeeTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
