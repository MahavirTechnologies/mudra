<?php

namespace Mahavirtech\Mudra\Filament\Resources\Students\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Mahavirtech\Mudra\Filament\Pages\PromoteStudents;
use Mahavirtech\Mudra\Filament\Resources\Students\StudentResource;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('promoteStudents')
                ->label('Promote students')
                ->url(PromoteStudents::getUrl())
                ->icon('heroicon-o-arrow-trending-up'),
            CreateAction::make(),
        ];
    }
}
