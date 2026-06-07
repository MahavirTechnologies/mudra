<?php

namespace Mahavirtech\Mudra\Filament\Resources\Standards\Pages;

use Filament\Resources\Pages\ViewRecord;
use Mahavirtech\Mudra\Filament\Resources\Standards\StandardResource;

class ViewStandard extends ViewRecord
{
    protected static string $resource = StandardResource::class;

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    public function getContentTabLabel(): ?string
    {
        return 'Details';
    }
}
