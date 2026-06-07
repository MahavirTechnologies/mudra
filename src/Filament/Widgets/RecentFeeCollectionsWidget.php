<?php

namespace Mahavirtech\Mudra\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Str;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;
use Mahavirtech\Mudra\Models\FeePayment;

class RecentFeeCollectionsWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent collections')
            ->description('Latest fee payments by date')
            ->query(
                FeePayment::query()
                    ->with(['studentFeeAssignment.student'])
                    ->latest('payment_date')
                    ->latest('id')
                    ->limit(10)
            )
            ->paginated(false)
            ->headerActions([
                Action::make('collectFees')
                    ->label('Collect fees')
                    ->url(FeePaymentResource::getUrl('create'))
                    ->icon('heroicon-o-banknotes'),
            ])
            ->columns([
                TextColumn::make('studentFeeAssignment.student.name')
                    ->label('Student')
                    ->placeholder('—'),
                TextColumn::make('amount_paid')
                    ->label('Amount')
                    ->prefix('₹ ')
                    ->numeric(2),
                TextColumn::make('payment_mode')
                    ->label('Mode')
                    ->formatStateUsing(fn (?string $state): string => $this->formatPaymentMode($state)),
                TextColumn::make('payment_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
            ]);
    }

    private function formatPaymentMode(?string $paymentMode): string
    {
        return match ($paymentMode) {
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'upi' => 'UPI',
            'other' => 'Other',
            default => filled($paymentMode) ? Str::of($paymentMode)->replace('_', ' ')->title()->toString() : '—',
        };
    }
}
