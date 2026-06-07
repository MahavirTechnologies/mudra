<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Mahavirtech\Mudra\Models\FeePayment;

class FeePaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Details')
                    ->schema([
                        TextEntry::make('studentFeeAssignment.student.name')
                            ->label('Student')
                            ->placeholder('-'),
                        TextEntry::make('studentFeeAssignment.student.admission_number')
                            ->label('Admission Number')
                            ->placeholder('-'),
                        TextEntry::make('studentFeeAssignment.classFeeStructure.standard.name')
                            ->label('Standard')
                            ->placeholder('-'),
                        TextEntry::make('studentFeeAssignment.classFeeStructure.academicSession.name')
                            ->label('Academic Session')
                            ->placeholder('-'),
                    ])
                    ->columns(4),
                Section::make('Payment Details')
                    ->schema([
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): ?string => filled($state) ? Str::of($state)->headline()->toString() : null)
                            ->color(fn (?string $state): string => match ($state) {
                                'completed' => 'success',
                                'pending' => 'warning',
                                'failed' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('payment_mode')
                            ->label('Payment Mode')
                            ->formatStateUsing(fn (?string $state): string => FeePaymentForm::formatPaymentMode($state)),
                        TextEntry::make('payment_date')
                            ->label('Payment Date')
                            ->date(),
                        TextEntry::make('user.name')
                            ->label('Created by')
                            ->placeholder('-'),
                        TextEntry::make('amount_payable')
                            ->label('Amount Payable')
                            ->prefix('₹ ')
                            ->numeric(2),
                        TextEntry::make('discount')
                            ->label('Discount')
                            ->prefix('₹ ')
                            ->numeric(2),
                        TextEntry::make('penalty_paid')
                            ->label('Penalty Paid')
                            ->prefix('₹ ')
                            ->numeric(2),
                        TextEntry::make('amount_paid')
                            ->label('Amount Paid')
                            ->prefix('₹ ')
                            ->numeric(2),
                        TextEntry::make('transaction_reference')
                            ->label('Transaction Reference')
                            ->placeholder('Not provided')
                            ->copyable()
                            ->columnSpanFull(),
                    ])
                    ->columns(4),
                Section::make('Applied Fees')
                    ->schema([
                        TextEntry::make('paid_months')
                            ->label('Paid Months')
                            ->state(fn (?FeePayment $record): array => array_values($record?->payment_details['paid_months'] ?? []))
                            ->bulleted()
                            ->placeholder('No months recorded'),
                        KeyValueEntry::make('other_fees')
                            ->label('Other Fees')
                            ->state(fn (?FeePayment $record): array => collect($record?->payment_details['other_fees'] ?? [])
                                ->mapWithKeys(fn ($amount, $feeType): array => [$feeType => '₹ '.number_format((float) $amount, 2)])
                                ->all())
                            ->keyLabel('Fee')
                            ->valueLabel('Amount')
                            ->placeholder('No other fees recorded'),
                    ])
                    ->columns(2),
                Section::make('Audit Trail')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                        TextEntry::make('deleted_at')
                            ->label('Deleted At')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(3),
            ]);

    }
}
