<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeTypes\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FeeTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-tag')
                    ->placeholder('Fee Type Name')
                    ->required()
                    ->maxLength(100),
                Toggle::make('is_mandatory')
                    ->label('Is Mandatory')
                    ->required(),
                Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ])
            ->columns(2);
    }
}
