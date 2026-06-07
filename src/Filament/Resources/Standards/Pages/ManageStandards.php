<?php

namespace Mahavirtech\Mudra\Filament\Resources\Standards\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Mahavirtech\Mudra\Filament\Resources\Standards\StandardResource;

class ManageStandards extends ManageRecords
{
    protected static string $resource = StandardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
