<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeSlabs;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\FeeSlabs\Pages\ManageFeeSlabs;
use Mahavirtech\Mudra\Filament\Resources\FeeSlabs\Schemas\FeeSlabForm;
use Mahavirtech\Mudra\Filament\Resources\FeeSlabs\Tables\FeeSlabsTable;
use Mahavirtech\Mudra\Models\FeeSlab;

class FeeSlabResource extends Resource
{
    protected static ?string $model = FeeSlab::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static string|\UnitEnum|null $navigationGroup = 'Fees Structure';

    public static function form(Schema $schema): Schema
    {
        return FeeSlabForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeeSlabsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFeeSlabs::route('/'),
        ];
    }
}
