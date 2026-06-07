<?php

namespace Mahavirtech\Mudra\Tests\Feature;

use Livewire\Livewire;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\ListFeePayments;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class DownloadFeePaymentVoucherTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function fee_payments_table_exposes_download_voucher_action(): void
    {
        $data = $this->createStudentWithFeeAssignment();
        $feePayment = $this->createFeePayment($data['assignment'], $data['user']);
        $this->actingAsMudraUser();

        Livewire::test(ListFeePayments::class)
            ->assertCanSeeTableRecords([$feePayment])
            ->assertTableActionExists('downloadFeePaymentVoucher');
    }
}
