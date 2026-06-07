<?php

namespace Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\ClassFeeStructureResource;

class ListClassFeeStructures extends ListRecords
{
    protected static string $resource = ClassFeeStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
