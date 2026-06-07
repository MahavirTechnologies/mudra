<?php

namespace Mahavirtech\Mudra\Filament\Resources\AcademicSessions;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Pages\ManageAcademicSessions;
use Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Schemas\AcademicSessionForm;
use Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Tables\AcademicSessionsTable;
use Mahavirtech\Mudra\Models\AcademicSession;

class AcademicSessionResource extends Resource
{
    protected static ?string $model = AcademicSession::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return AcademicSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicSessionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAcademicSessions::route('/'),
        ];
    }
}
