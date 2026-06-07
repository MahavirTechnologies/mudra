<?php

namespace Mahavirtech\Mudra\Filament\Actions;

use Filament\Actions\Action;
use Mahavirtech\Mudra\Models\FeePayment;

class PrintFeePaymentReceiptAction
{
    public static function make(): Action
    {
        return Action::make('printFeePaymentReceipt')
            ->label('Print Receipt')
            ->tooltip('Print Fee Receipt')
            ->icon('heroicon-o-printer')
            ->color('gray')
            ->url(fn (FeePayment $record): string => route('mudra.fee-payments.receipt.print', $record))
            ->openUrlInNewTab();
    }
}
