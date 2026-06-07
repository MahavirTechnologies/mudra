<?php

namespace Mahavirtech\Mudra\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;
use Mahavirtech\Mudra\Models\FeePayment;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FeePaymentVoucherService
{
    public function __construct(
        protected SchoolSettingsService $schoolSettings,
    ) {}

    public function download(FeePayment $feePayment): StreamedResponse
    {
        $feePayment->loadMissing([
            'studentFeeAssignment.student.standard',
            'studentFeeAssignment.student.division',
            'studentFeeAssignment.student.academicSession',
            'studentFeeAssignment.classFeeStructure.standard',
            'studentFeeAssignment.classFeeStructure.academicSession',
            'user',
        ]);

        $pdfContent = $this->renderPdf($feePayment);
        $filename = $this->filename($feePayment);

        return response()->streamDownload(
            fn () => print ($pdfContent),
            $filename,
            ['Content-Type' => 'application/pdf'],
        );
    }

    protected function renderPdf(FeePayment $feePayment): string
    {
        $html = view('mudra::documents.fee-payment-voucher', $this->viewData($feePayment))->render();

        $options = new Options;
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * @return array<string, mixed>
     */
    protected function viewData(FeePayment $feePayment): array
    {
        $assignment = $feePayment->studentFeeAssignment;
        $student = $assignment?->student;
        $classFeeStructure = $assignment?->classFeeStructure;
        $school = $this->schoolSettings->all();
        $paymentDetails = $feePayment->payment_details ?? [];

        return [
            'school' => [
                'name' => $this->schoolSettings->getSchoolName(),
                'tagline' => $school['tagline'] ?? null,
                'address' => $this->formatAddress($school),
                'phone' => $school['phone'] ?? null,
                'email' => $school['email'] ?? null,
                'website' => $school['website'] ?? null,
                'school_code' => $school['school_code'] ?? null,
                'footer_note' => $school['footer_note'] ?? null,
            ],
            'voucher' => [
                'number' => sprintf('FPV-%06d', $feePayment->id),
                'generated_at' => now()->format('d M Y, h:i A'),
            ],
            'student' => [
                'name' => $student?->name,
                'admission_number' => $student?->admission_number,
                'standard' => $classFeeStructure?->standard?->name ?? $student?->standard?->name,
                'division' => $student?->division?->name,
                'academic_session' => $classFeeStructure?->academicSession?->name ?? $student?->academicSession?->name,
                'parent_name' => $student?->parent_name,
                'parent_contact' => $student?->parent_contact,
            ],
            'payment' => [
                'date' => $feePayment->payment_date?->format('d M Y'),
                'mode' => FeePaymentForm::formatPaymentMode($feePayment->payment_mode),
                'transaction_reference' => $feePayment->transaction_reference,
                'status' => ucfirst((string) $feePayment->status),
                'recorded_by' => $feePayment->user?->name,
            ],
            'fee_items' => $this->buildFeeItems($feePayment, $classFeeStructure?->fee_breakdown ?? []),
            'summary' => [
                'amount_payable' => (float) $feePayment->amount_payable,
                'discount' => (float) $feePayment->discount,
                'penalty_paid' => (float) $feePayment->penalty_paid,
                'amount_paid' => (float) $feePayment->amount_paid,
            ],
            'paid_months' => array_values($paymentDetails['paid_months'] ?? []),
            'other_fees' => collect($paymentDetails['other_fees'] ?? [])
                ->map(fn ($amount, $feeType) => [
                    'label' => (string) $feeType,
                    'amount' => (float) $amount,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $feeBreakdown
     * @return array<int, array{description: string, amount: float}>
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
                'description' => "Monthly Fee — {$month}",
                'amount' => $monthlyFee,
            ];
        }

        foreach ($otherFees as $feeType => $amount) {
            $items[] = [
                'description' => (string) $feeType,
                'amount' => (float) $amount,
            ];
        }

        return $items;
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

    /**
     * @param  array<string, mixed>  $school
     */
    protected function formatAddress(array $school): ?string
    {
        $parts = array_filter([
            $school['address'] ?? null,
            $school['city'] ?? null,
            $school['state'] ?? null,
            $school['postal_code'] ?? null,
        ], fn ($part) => filled($part));

        return $parts === [] ? null : implode(', ', $parts);
    }

    protected function filename(FeePayment $feePayment): string
    {
        $admissionNumber = $feePayment->studentFeeAssignment?->student?->admission_number ?? 'student';
        $sanitizedAdmissionNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $admissionNumber) ?: 'student';

        return sprintf(
            'fee-payment-voucher-%s-%s.pdf',
            $sanitizedAdmissionNumber,
            $feePayment->payment_date?->format('Y-m-d') ?? $feePayment->id,
        );
    }
}
