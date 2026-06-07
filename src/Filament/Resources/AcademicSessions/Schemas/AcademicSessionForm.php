<?php

namespace Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Mahavirtech\Mudra\Models\AcademicSession;

class AcademicSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-calendar-days')
                    ->placeholder('Academic Session Name')
                    ->required()
                    ->maxLength(100),
                DatePicker::make('start_date')
                    ->prefixIcon('heroicon-o-calendar')
                    ->placeholder('Select session start date')
                    ->required()
                    ->disabled(fn (?AcademicSession $record): bool => $record instanceof AcademicSession && $record->exists && $record->status === 'active'),
                DatePicker::make('end_date')
                    ->prefixIcon('heroicon-o-calendar')
                    ->placeholder('Select session end date')
                    ->required()
                    ->disabled(fn (?AcademicSession $record): bool => $record instanceof AcademicSession && $record->exists && $record->status === 'active'),
                Components\Hidden::make('status')
                    ->default('inactive')
                    ->required(),
                Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ])
            ->columns(3);
    }
}
