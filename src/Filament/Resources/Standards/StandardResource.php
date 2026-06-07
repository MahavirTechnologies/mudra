<?php

namespace Mahavirtech\Mudra\Filament\Resources\Standards;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\Standards\Pages\ManageStandards;
use Mahavirtech\Mudra\Filament\Resources\Standards\Pages\ViewStandard;
use Mahavirtech\Mudra\Filament\Resources\Standards\RelationManagers\DivisionsRelationManager;
use Mahavirtech\Mudra\Filament\Resources\Standards\Schemas\StandardForm;
use Mahavirtech\Mudra\Filament\Resources\Standards\Tables\StandardsTable;
use Mahavirtech\Mudra\Models\Standard;

class StandardResource extends Resource
{
    protected static ?string $model = Standard::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return StandardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StandardsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            DivisionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageStandards::route('/'),
            'view' => ViewStandard::route('/{record}'),
        ];
    }
}
