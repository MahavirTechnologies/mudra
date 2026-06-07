<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeTypes;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\FeeTypes\Pages\ManageFeeTypes;
use Mahavirtech\Mudra\Filament\Resources\FeeTypes\Schemas\FeeTypeForm;
use Mahavirtech\Mudra\Filament\Resources\FeeTypes\Tables\FeeTypesTable;
use Mahavirtech\Mudra\Models\FeeType;

class FeeTypeResource extends Resource
{
    protected static ?string $model = FeeType::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|\UnitEnum|null $navigationGroup = 'Fees Structure';

    public static function form(Schema $schema): Schema
    {
        return FeeTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeeTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFeeTypes::route('/'),
        ];
    }
}
