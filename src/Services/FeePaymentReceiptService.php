<?php

namespace Mahavirtech\Mudra\Services;

use Illuminate\Contracts\View\View;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;
use Mahavirtech\Mudra\Models\FeePayment;

class FeePaymentReceiptService
{
    public function __construct(
        protected SchoolSettingsService $schoolSettings,
    ) {}

    public function prepare(FeePayment $feePayment): FeePayment
    {
        $feePayment->loadMissing([
            'studentFeeAssignment.student.standard',
            'studentFeeAssignment.student.division',
            'studentFeeAssignment.classFeeStructure.standard',
            'user',
        ]);

        return $feePayment;
    }

    public function printView(FeePayment $feePayment): View
    {
        return view('mudra::documents.fee-payment-receipt', $this->viewData(
            $this->prepare($feePayment),
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function viewData(FeePayment $feePayment): array
    {
        $assignment = $feePayment->studentFeeAssignment;
        $student = $assignment?->student;
        $classFeeStructure = $assignment?->classFeeStructure;
        $school = $this->schoolSettings->all();
        $feeBreakdown = $classFeeStructure?->fee_breakdown ?? [];

        $standard = $classFeeStructure?->standard?->name ?? $student?->standard?->name;
        $division = $student?->division?->name;

        return [
            'school' => [
                'name' => $this->schoolSettings->getSchoolName(),
                'phone' => $school['phone'] ?? null,
                'footer_note' => $school['footer_note'] ?? null,
            ],
            'receipt' => [
                'number' => sprintf('FPR-%06d', $feePayment->id),
                'time' => now()->format('h:i A'),
            ],
            'student' => [
                'name' => $student?->name,
                'admission_number' => $student?->admission_number,
                'standard' => filled($division) ? "{$standard}/{$division}" : $standard,
            ],
            'payment' => [
                'date' => $feePayment->payment_date?->format('d/m/Y'),
                'mode' => FeePaymentForm::formatPaymentMode($feePayment->payment_mode),
                'transaction_reference' => $feePayment->transaction_reference,
                'recorded_by' => $feePayment->user?->name,
            ],
            'fee_items' => $this->buildFeeItems($feePayment, $feeBreakdown),
            'summary' => [
                'amount_payable' => (float) $feePayment->amount_payable,
                'discount' => (float) $feePayment->discount,
                'penalty_paid' => (float) $feePayment->penalty_paid,
                'amount_paid' => (float) $feePayment->amount_paid,
                'amount_payable_formatted' => $this->formatAmount((float) $feePayment->amount_payable),
                'discount_formatted' => $this->formatAmount((float) $feePayment->discount),
                'penalty_paid_formatted' => $this->formatAmount((float) $feePayment->penalty_paid),
                'amount_paid_formatted' => $this->formatAmount((float) $feePayment->amount_paid),
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $feeBreakdown
     * @return array<int, array{description: string, amount: float, amount_formatted: string}>
     */
    protected function buildFeeItems(FeePayment $feePayment, array $feeBreakdown): array
    {
        $paymentDetails = $feePayment->payment_details ?? [];
        $paidMonths = array_values($paymentDetails['paid_months'] ?? []);
        $otherFees = $paymentDetails['other_fees'] ?? [];
        $monthlyFee = $this->monthlyFeeAmount($feeBreakdown);
        $items = [];

        foreach ($paidMonths as $month) {
            $items[] = [
                'description' => "Fee {$month}",
                'amount' => $monthlyFee,
                'amount_formatted' => $this->formatAmount($monthlyFee),
            ];
        }

        foreach ($otherFees as $feeType => $amount) {
            $amount = (float) $amount;
            $items[] = [
                'description' => (string) $feeType,
                'amount' => $amount,
                'amount_formatted' => $this->formatAmount($amount),
            ];
        }

        return $items;
    }

    protected function formatAmount(float $amount): string
    {
        return 'Rs.'.number_format($amount, 2, '.', '');
    }

    /**
     * @param  array<int, array<string, mixed>>  $feeBreakdown
     */
    protected function monthlyFeeAmount(array $feeBreakdown): float
    {
        return (float) collect($feeBreakdown)
            ->filter(fn (array $item) => ($item['frequency'] ?? null) === 'monthly')
            ->sum(fn (array $item) => (float) ($item['amount'] ?? 0));
    }
}
