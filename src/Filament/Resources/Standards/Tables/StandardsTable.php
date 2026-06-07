<?php

namespace Mahavirtech\Mudra\Filament\Resources\Standards\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\Standards\StandardResource;
use Mahavirtech\Mudra\Models\Standard;

class StandardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('divisions_count')
                    ->counts('divisions')
                    ->label('Divisions')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Created by')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('divisions')
                    ->label('Divisions')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->url(fn (Standard $record): string => StandardResource::getUrl('view', [
                        'record' => $record,
                        'relation' => 0,
                    ]))
                    ->tooltip('Manage divisions for this standard')
                    ->iconButton(),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ])
            ->emptyStateHeading('No Standards Found')
            ->emptyStateDescription('Start creating standards by creating a new standard record.')
            ->emptyStateIcon('heroicon-o-academic-cap');
    }
}
