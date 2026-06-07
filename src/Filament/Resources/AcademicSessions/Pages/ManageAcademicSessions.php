<?php

namespace Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Mahavirtech\Mudra\Filament\Resources\AcademicSessions\AcademicSessionResource;

class ManageAcademicSessions extends ManageRecords
{
    protected static string $resource = AcademicSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(false),
        ];
    }
}
