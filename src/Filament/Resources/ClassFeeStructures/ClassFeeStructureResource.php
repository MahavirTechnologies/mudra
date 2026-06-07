<?php

namespace Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages\CreateClassFeeStructure;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages\EditClassFeeStructure;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Pages\ListClassFeeStructures;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Schemas\ClassFeeStructureForm;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Tables\ClassFeeStructuresTable;
use Mahavirtech\Mudra\Models\ClassFeeStructure;

class ClassFeeStructureResource extends Resource
{
    protected static ?string $model = ClassFeeStructure::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Fees Structure';

    public static function form(Schema $schema): Schema
    {
        return ClassFeeStructureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassFeeStructuresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassFeeStructures::route('/'),
            'create' => CreateClassFeeStructure::route('/create'),
            'edit' => EditClassFeeStructure::route('/{record}/edit'),
        ];
    }
}
