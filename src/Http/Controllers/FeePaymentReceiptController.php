<?php

namespace Mahavirtech\Mudra\Http\Controllers;

use Illuminate\Contracts\View\View;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Services\FeePaymentReceiptService;

class FeePaymentReceiptController
{
    public function __invoke(FeePayment $feePayment, FeePaymentReceiptService $receiptService): View
    {
        return $receiptService->printView($feePayment);
    }
}
