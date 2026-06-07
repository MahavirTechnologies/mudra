<?php

namespace Mahavirtech\Mudra\Filament\Resources\Standards\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StandardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->placeholder('Standard Name')
                    ->required()
                    ->maxLength(100),
                Components\Hidden::make('user_id')
                    ->default(auth()->id())
                    ->required(),
            ]);
    }
}
