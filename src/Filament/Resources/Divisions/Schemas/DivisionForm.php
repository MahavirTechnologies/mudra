<?php

namespace Mahavirtech\Mudra\Filament\Resources\Divisions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-squares-2x2')
                    ->placeholder('Division Name')
                    ->required()
                    ->maxLength(100),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->placeholder('Select a standard')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->prefixIcon('heroicon-o-user')
                    ->placeholder('Select the creator')
                    ->required(),
            ]);
    }
}
