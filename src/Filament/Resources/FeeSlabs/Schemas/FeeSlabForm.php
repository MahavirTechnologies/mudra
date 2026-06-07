<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeeSlabs\Schemas;

use Filament\Forms\Components;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeeSlabForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->prefixIcon('heroicon-o-list-bullet')
                    ->placeholder('Fee Slab Name')
                    ->required()
                    ->maxLength(100),
                Textarea::make('description')
                    ->placeholder('Add a short description for this fee slab')
                    ->rows(3)
                    ->columnSpanFull(),
                Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ])
            ->columns(2);
    }
}
