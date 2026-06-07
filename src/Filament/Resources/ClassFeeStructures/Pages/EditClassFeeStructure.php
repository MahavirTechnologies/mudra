<?php

namespace Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\ClassFeeStructureResource;
use Mahavirtech\Mudra\Services\ClassFeeStructureService;

class EditClassFeeStructure extends EditRecord
{
    protected static string $resource = ClassFeeStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return ClassFeeStructureService::syncAmount($data);
    }
}
