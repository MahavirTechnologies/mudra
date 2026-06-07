<?php

use Illuminate\Support\Facades\Route;
use Mahavirtech\Mudra\Http\Controllers\FeePaymentReceiptController;

Route::middleware(['web', 'auth'])
    ->prefix('mudra')
    ->name('mudra.')
    ->group(function (): void {
        Route::get('fee-payments/{feePayment}/receipt/print', FeePaymentReceiptController::class)
            ->name('fee-payments.receipt.print');
    });
