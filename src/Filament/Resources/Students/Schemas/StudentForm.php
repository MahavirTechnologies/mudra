<?php

namespace Mahavirtech\Mudra\Filament\Resources\Students\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Mahavirtech\Mudra\Models\AcademicSession;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admission_number')
                    ->prefixIcon('heroicon-o-identification')
                    ->required()
                    ->placeholder('Enter admission number')
                    ->maxLength(50),
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-user')
                    ->required()
                    ->placeholder('Enter student name')
                    ->maxLength(200),
                DatePicker::make('dob')
                    ->prefixIcon('heroicon-o-calendar')
                    ->required()
                    ->placeholder('Select date of birth'),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->placeholder('Select standard')
                    ->required(),
                Select::make('division_id')
                    ->relationship('division', 'name')
                    ->prefixIcon('heroicon-o-squares-2x2')
                    ->placeholder('Select division')
                    ->required(),
                Select::make('academic_session_id')
                    ->relationship('academicSession', 'name')
                    ->prefixIcon('heroicon-o-calendar-days')
                    ->placeholder('Select academic session')
                    ->default(AcademicSession::where('status', 'active')->first()->id)
                    ->required(),
                TextInput::make('parent_name')
                    ->prefixIcon('heroicon-o-user-circle')
                    ->required()
                    ->placeholder('Enter parent or guardian name')
                    ->maxLength(200),
                TextInput::make('parent_contact')
                    ->prefixIcon('heroicon-o-phone')
                    ->required()
                    ->placeholder('Enter parent contact number')
                    ->maxLength(20),
                Textarea::make('address')
                    ->columnSpanFull()
                    ->placeholder('Enter address'),
                Components\Hidden::make('status')
                    ->default('active')
                    ->required(),
                Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }
}
