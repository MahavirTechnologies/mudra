<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeSlabs\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Mahavirtech\Mudra\Filament\Resources\FeeSlabs\FeeSlabResource;

class ManageFeeSlabs extends ManageRecords
{
    protected static string $resource = FeeSlabResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
