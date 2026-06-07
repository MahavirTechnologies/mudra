<?php

namespace Mahavirtech\Mudra\Filament\Actions;

use Filament\Actions\Action;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Services\FeePaymentVoucherService;

class DownloadFeePaymentVoucherAction
{
    public static function make(): Action
    {
        return Action::make('downloadFeePaymentVoucher')
            ->label('Download Voucher')
            ->tooltip('Download Fee Payment Voucher')
            ->icon('heroicon-o-document-arrow-down')
            ->color('gray')
            ->action(function (FeePayment $record) {
                return app(FeePaymentVoucherService::class)->download($record);
            });
    }
}
