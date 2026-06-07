<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages;

use Filament\Resources\Pages\ViewRecord;
use Mahavirtech\Mudra\Filament\Actions\DownloadFeePaymentVoucherAction;
use Mahavirtech\Mudra\Filament\Actions\PrintFeePaymentReceiptAction;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;

class ViewFeePayment extends ViewRecord
{
    protected static string $resource = FeePaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PrintFeePaymentReceiptAction::make(),
            DownloadFeePaymentVoucherAction::make(),
        ];
    }
}
