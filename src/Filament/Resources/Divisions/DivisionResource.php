<?php

namespace Mahavirtech\Mudra\Filament\Resources\Divisions;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\Divisions\Pages\ManageDivisions;
use Mahavirtech\Mudra\Filament\Resources\Divisions\Schemas\DivisionForm;
use Mahavirtech\Mudra\Filament\Resources\Divisions\Tables\DivisionsTable;
use Mahavirtech\Mudra\Models\Division;

class DivisionResource extends Resource
{
    protected static ?string $model = Division::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string|\UnitEnum|null $navigationGroup = 'Class';

    public static function form(Schema $schema): Schema
    {
        return DivisionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DivisionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDivisions::route('/'),
        ];
    }
}
