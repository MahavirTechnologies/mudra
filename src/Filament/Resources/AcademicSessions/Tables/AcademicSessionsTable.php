<?php

namespace Mahavirtech\Mudra\Filament\Resources\AcademicSessions\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Models\AcademicSession;

class AcademicSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    }),
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable()
                    ->label('Created by')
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
                EditAction::make()->iconButton(),
                ActionGroup::make([
                    Action::make('markInactive')
                        ->label('Mark as inactive')
                        ->icon(Heroicon::OutlinedNoSymbol)
                        ->visible(fn (AcademicSession $record): bool => $record->status === 'active')
                        ->action(fn (AcademicSession $record) => $record->update(['status' => 'inactive']))
                        ->requiresConfirmation()
                        ->successNotificationTitle('Academic session marked as inactive'),
                    Action::make('markActive')
                        ->label('Mark as active')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->visible(fn (AcademicSession $record): bool => $record->status !== 'active')
                        ->action(function (AcademicSession $record) {
                            $currentAcademicSession = AcademicSession::where('status', 'active')->first();
                            if ($currentAcademicSession) {
                                $currentAcademicSession->update(['status' => 'inactive']);
                                $currentAcademicSession->save();
                            }
                            $record->update(['status' => 'active']);
                            $record->save();
                        })
                        ->requiresConfirmation()
                        ->successNotificationTitle('Academic session marked as active'),
                ])
                    ->label('Status')
                    ->icon(Heroicon::EllipsisVertical)
                    ->iconButton()
                    ->tooltip('Change session status'),
                DeleteAction::make()->iconButton()
                    ->visible(fn (AcademicSession $record): bool => $record->status === 'inactive'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ])
            ->emptyStateHeading('No Academic Sessions Found')
            ->emptyStateDescription('Start creating academic sessions by creating a new academic session record.')
            ->emptyStateIcon('heroicon-o-calendar');
    }
}
