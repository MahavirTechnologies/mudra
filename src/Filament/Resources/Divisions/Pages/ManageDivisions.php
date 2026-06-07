<?php

namespace Mahavirtech\Mudra\Filament\Resources\Divisions\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Mahavirtech\Mudra\Filament\Resources\Divisions\DivisionResource;

class ManageDivisions extends ManageRecords
{
    protected static string $resource = DivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
