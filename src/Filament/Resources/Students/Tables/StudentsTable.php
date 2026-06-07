<?php

namespace Mahavirtech\Mudra\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Exports\StudentExporter;
use Mahavirtech\Mudra\Filament\Imports\StudentImporter;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('admission_number')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('standard.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('division.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('academicSession.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('parent_contact')
                    ->searchable(),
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
                SelectFilter::make('standard')
                    ->label('Standard')
                    ->relationship('standard', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->headerActions([
                ImportAction::make()
                    ->importer(StudentImporter::class),
                ExportAction::make()
                    ->exporter(StudentExporter::class),
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ])
            ->emptyStateHeading('No Students Found')
            ->emptyStateDescription('Start creating students by creating a new student record.')
            ->emptyStateIcon('heroicon-o-user-group');
    }
}
