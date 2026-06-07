<?php

namespace Mahavirtech\Mudra\Tests\Feature;

use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FeePaymentReceiptTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function authenticated_users_can_print_a_fee_payment_receipt(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user']);

        $response = $this->actingAs($data['user'])
            ->get(route('mudra.fee-payments.receipt.print', $feePayment));

        $response->assertOk();
        $response->assertViewIs('mudra::documents.fee-payment-receipt');
        $response->assertSee($data['student']->name);
        $response->assertSee($data['student']->admission_number);
    }

    #[Test]
    public function guests_cannot_print_a_fee_payment_receipt(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user']);

        $response = $this->get(route('mudra.fee-payments.receipt.print', $feePayment));

        $this->assertGuest();
        $this->assertFalse($response->isSuccessful());
    }
}
