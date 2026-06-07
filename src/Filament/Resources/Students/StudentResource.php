<?php

namespace Mahavirtech\Mudra\Filament\Resources\Students;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\Students\Pages\CreateStudent;
use Mahavirtech\Mudra\Filament\Resources\Students\Pages\EditStudent;
use Mahavirtech\Mudra\Filament\Resources\Students\Pages\ListStudents;
use Mahavirtech\Mudra\Filament\Resources\Students\Schemas\StudentForm;
use Mahavirtech\Mudra\Filament\Resources\Students\Tables\StudentsTable;
use Mahavirtech\Mudra\Models\Student;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return StudentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentsTable::configure($table);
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
            'index' => ListStudents::route('/'),
            'create' => CreateStudent::route('/create'),
            'edit' => EditStudent::route('/{record}/edit'),
        ];
    }
}
