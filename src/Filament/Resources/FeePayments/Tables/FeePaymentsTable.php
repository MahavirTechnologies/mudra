<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Actions\DownloadFeePaymentVoucherAction;
use Mahavirtech\Mudra\Filament\Actions\PrintFeePaymentReceiptAction;
use Mahavirtech\Mudra\Filament\Exports\FeePaymentExporter;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;

class FeePaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('studentFeeAssignment.student.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('studentFeeAssignment.student.admission_number')
                    ->label('Adm. No.')
                    ->searchable(),
                TextColumn::make('studentFeeAssignment.classFeeStructure.standard.name')
                    ->label('Standard')
                    ->searchable(),
                TextColumn::make('amount_payable')
                    ->label('Amt. Payable')
                    ->prefix('₹ ')
                    ->numeric(2)
                    ->summarize(
                        Sum::make()
                            ->label('Total')
                            ->prefix('₹ ')
                            ->numeric(2)
                    )
                    ->sortable(),
                TextColumn::make('discount')
                    ->label('Discount')
                    ->prefix('₹ ')
                    ->numeric(2)
                    ->summarize(
                        Sum::make()
                            ->label('Total')
                            ->prefix('₹ ')
                            ->numeric(2)
                    )
                    ->sortable(),
                TextColumn::make('amount_paid')
                    ->label('Amt. Paid')
                    ->prefix('₹ ')
                    ->numeric(2)
                    ->summarize(
                        Sum::make()
                            ->label('Total')
                            ->prefix('₹ ')
                            ->numeric(2)
                    )
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_mode')->formatStateUsing(fn (?string $state): string => FeePaymentForm::formatPaymentMode($state))
                    ->label('Payment Mode'),
                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Created by')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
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
                    ->relationship('studentFeeAssignment.classFeeStructure.standard', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(FeePaymentExporter::class),
            ])
            ->recordActions([
                PrintFeePaymentReceiptAction::make()->iconButton(),
                DownloadFeePaymentVoucherAction::make()->iconButton(),
                ViewAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No Fee Payments Found')
            ->emptyStateDescription('Start creating fee payments by creating a new fee payment record.')
            ->emptyStateIcon('heroicon-o-credit-card');

    }
}
