<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Mahavirtech\Mudra\Services\FeePaymentReceiptService;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FeePaymentReceiptServiceTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_builds_receipt_view_data(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user'], [
            'amount_payable' => 1000,
            'discount' => 100,
            'amount_paid' => 900,
            'penalty_paid' => 0,
            'payment_mode' => 'upi',
            'transaction_reference' => 'TXN-123',
        ]);

        $viewData = app(FeePaymentReceiptService::class)->viewData($feePayment);

        $this->assertSame($data['student']->name, $viewData['student']['name']);
        $this->assertSame($data['student']->admission_number, $viewData['student']['admission_number']);
        $this->assertSame('UPI', $viewData['payment']['mode']);
        $this->assertSame('TXN-123', $viewData['payment']['transaction_reference']);
        $this->assertSame(900.0, $viewData['summary']['amount_paid']);
        $this->assertStringStartsWith('FPR-', $viewData['receipt']['number']);
    }

    #[Test]
    public function it_renders_print_view(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user']);

        $view = app(FeePaymentReceiptService::class)->printView($feePayment);

        $this->assertSame('mudra::documents.fee-payment-receipt', $view->name());
    }
}
