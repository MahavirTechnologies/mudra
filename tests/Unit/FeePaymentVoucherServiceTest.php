<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Mahavirtech\Mudra\Services\FeePaymentVoucherService;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FeePaymentVoucherServiceTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_builds_a_pdf_download_response_with_expected_headers(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user'], [
            'amount_payable' => 1000,
            'discount' => 0,
            'amount_paid' => 1000,
            'payment_mode' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response = app(FeePaymentVoucherService::class)->download($feePayment);

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString(
            'fee-payment-voucher-',
            $response->headers->get('Content-Disposition'),
        );
        $this->assertStringContainsString('.pdf', $response->headers->get('Content-Disposition'));
    }
}
