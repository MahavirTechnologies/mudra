<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages;

use Filament\Resources\Pages\CreateRecord;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class CreateFeePayment extends CreateRecord
{
    protected static string $resource = FeePaymentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['payment_details'] = [
            'paid_months' => FeePaymentForm::paidMonthKeysForNewPayment($data['monthly_fees'] ?? []),
            'other_fees' => FeePaymentForm::paidOtherFeesForNewPayment($data['other_fees'] ?? []),
        ];

        $data['penalty_paid'] = 0;
        $data['status'] = 'completed';
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function afterCreate()
    {
        $record = $this->record;

        $feePayments = FeePayment::where('student_fee_assignment_id', $record->student_fee_assignment_id)
            ->where('status', 'completed')
            ->select('amount_paid', 'penalty_paid', 'payment_details', 'discount')->get();

        $totalAmountPaid = 0;
        $penaltyPaid = 0;
        $discount = 0;
        $paymentDetails = [
            'other_fees' => [],
            'paid_months' => [],
        ];

        if ($feePayments) {
            foreach ($feePayments as $feePayment) {
                $totalAmountPaid += $feePayment['amount_paid'];
                $penaltyPaid += $feePayment['penalty_paid'];
                $discount += $feePayment['discount'];
                $details = $feePayment['payment_details'] ?? [];
                $paymentDetails['paid_months'] = array_merge($paymentDetails['paid_months'], $details['paid_months'] ?? []);
                $paymentDetails['other_fees'] = array_merge($paymentDetails['other_fees'], $details['other_fees'] ?? []);
            }
        }

        $studentFeeAssignment = StudentFeeAssignment::where('id', $record->student_fee_assignment_id)->first();
        $studentFeeAssignment->update([
            'payment_details' => $paymentDetails,
            'penalties' => $penaltyPaid,
            'discounts' => $discount,
            'status' => $totalAmountPaid >= $studentFeeAssignment->final_amount ? 'paid' : 'partial',
        ]);
    }
}
