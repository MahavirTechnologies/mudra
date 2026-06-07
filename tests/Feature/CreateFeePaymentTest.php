<?php

namespace Mahavirtech\Mudra\Tests\Feature;

use Livewire\Livewire;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\CreateFeePayment;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class CreateFeePaymentTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_creates_a_fee_payment_and_updates_assignment_status(): void
    {
        $data = $this->createStudentWithFeeAssignment([
            'final_amount' => 2000,
        ]);
        $this->actingAs($data['user']);

        Livewire::test(CreateFeePayment::class)
            ->fillForm([
                'student_id' => $data['student']->id,
                'student_fee_assignment_id' => $data['assignment']->id,
                'monthly_fees' => [
                    [
                        'month' => 'Jan-26',
                        'fee_amount' => 1000,
                        'is_paid' => true,
                        'already_paid' => false,
                    ],
                    [
                        'month' => 'Feb-26',
                        'fee_amount' => 1000,
                        'is_paid' => true,
                        'already_paid' => false,
                    ],
                ],
                'other_fees' => [],
                'amount_payable' => 2000,
                'discount' => 0,
                'penalty_paid' => 0,
                'amount_paid' => 2000,
                'payment_date' => now()->toDateString(),
                'payment_mode' => 'cash',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertSame(1, FeePayment::query()->count());

        $feePayment = FeePayment::query()->first();
        $this->assertSame('completed', $feePayment->status);
        $this->assertSame($data['user']->id, $feePayment->user_id);
        $this->assertSame(['Jan-26', 'Feb-26'], $feePayment->payment_details['paid_months']);

        $assignment = StudentFeeAssignment::query()->find($data['assignment']->id);
        $this->assertSame('paid', $assignment->status);
        $this->assertSame(['Jan-26', 'Feb-26'], $assignment->payment_details['paid_months']);
    }

    #[Test]
    public function it_marks_assignment_as_partial_when_payment_is_incomplete(): void
    {
        $data = $this->createStudentWithFeeAssignment([
            'final_amount' => 5000,
        ]);
        $this->actingAs($data['user']);

        Livewire::test(CreateFeePayment::class)
            ->fillForm([
                'student_id' => $data['student']->id,
                'student_fee_assignment_id' => $data['assignment']->id,
                'monthly_fees' => [
                    [
                        'month' => 'Jan-26',
                        'fee_amount' => 1000,
                        'is_paid' => true,
                        'already_paid' => false,
                    ],
                ],
                'other_fees' => [],
                'amount_payable' => 1000,
                'discount' => 0,
                'penalty_paid' => 0,
                'amount_paid' => 1000,
                'payment_date' => now()->toDateString(),
                'payment_mode' => 'upi',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $assignment = StudentFeeAssignment::query()->find($data['assignment']->id);
        $this->assertSame('partial', $assignment->status);
    }
}
