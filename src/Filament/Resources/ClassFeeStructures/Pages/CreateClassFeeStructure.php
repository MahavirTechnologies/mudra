<?php

namespace Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages;

use Filament\Resources\Pages\CreateRecord;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\ClassFeeStructureResource;
use Mahavirtech\Mudra\Services\ClassFeeStructureService;

class CreateClassFeeStructure extends CreateRecord
{
    protected static string $resource = ClassFeeStructureResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ClassFeeStructureService::syncAmount($data);
    }
}
