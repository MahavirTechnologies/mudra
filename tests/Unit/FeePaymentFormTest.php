<?php

namespace Mahavirtech\Mudra\Tests\Unit;

use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FeePaymentFormTest extends TestCase
{
    #[Test]
    public function it_extracts_paid_month_keys_for_new_payment(): void
    {
        $monthlyFees = [
            ['month' => 'Jan-26', 'is_paid' => true, 'already_paid' => false],
            ['month' => 'Feb-26', 'is_paid' => false, 'already_paid' => false],
            ['month' => 'Mar-26', 'is_paid' => true, 'already_paid' => true],
        ];

        $this->assertSame(
            ['Jan-26'],
            FeePaymentForm::paidMonthKeysForNewPayment($monthlyFees),
        );
    }

    #[Test]
    public function it_extracts_paid_other_fees_for_new_payment(): void
    {
        $otherFees = [
            ['fee_type' => 'Admission Fee', 'fee_amount' => 500, 'is_paid' => true, 'already_paid' => false],
            ['fee_type' => 'Transport Fee', 'fee_amount' => 200, 'is_paid' => false, 'already_paid' => false],
            ['fee_type' => 'Library Fee', 'fee_amount' => 100, 'is_paid' => true, 'already_paid' => true],
        ];

        $this->assertSame(
            ['Admission Fee' => 500.0],
            FeePaymentForm::paidOtherFeesForNewPayment($otherFees),
        );
    }

    #[Test]
    public function it_formats_payment_modes(): void
    {
        $this->assertSame('Cash', FeePaymentForm::formatPaymentMode('cash'));
        $this->assertSame('Bank Transfer', FeePaymentForm::formatPaymentMode('bank_transfer'));
        $this->assertSame('UPI', FeePaymentForm::formatPaymentMode('upi'));
        $this->assertSame('-', FeePaymentForm::formatPaymentMode(null));
    }
}
