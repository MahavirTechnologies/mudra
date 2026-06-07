<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas;

use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Mahavirtech\Mudra\Models\FeeType;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Models\StudentFeeAssignment;

class FeePaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // SECTION 1: Student Details
                Section::make('Student Details')
                    ->schema([
                        Select::make('student_id')
                            ->label('Select Student')
                            ->options(fn () => Student::pluck('name', 'id'))
                            ->searchable()
                            ->prefixIcon('heroicon-o-user')
                            ->placeholder('Search and select a student')
                            ->preload()
                            ->reactive()
                            ->afterStateHydrated(function ($state, Set $set) {
                                if (filled($state)) {
                                    FeePaymentForm::loadStudentDetails($state, $set);
                                }
                            })
                            ->afterStateUpdated(fn ($state, Set $set) => FeePaymentForm::loadStudentDetails($state, $set))
                            ->required(),

                        TextInput::make('admission_number')
                            ->label('Admission Number')
                            ->prefixIcon('heroicon-o-identification')
                            ->placeholder('Auto-filled after student selection')
                            ->disabled(),

                        TextInput::make('standard')
                            ->label('Standard')
                            ->prefixIcon('heroicon-o-academic-cap')
                            ->placeholder('Auto-filled after student selection')
                            ->disabled(),

                        TextInput::make('academic_year')
                            ->label('Academic Year')
                            ->prefixIcon('heroicon-o-calendar')
                            ->placeholder('Auto-filled after student selection')
                            ->disabled(),

                        Hidden::make('student_fee_assignment_id'),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
                // SECTION 2: Fees Details (Simplified - No Tabs, Side-by-Side)
                Section::make('Fees Details')
                    ->schema([
                        Flex::make([
                            // Monthly Fees Section
                            Section::make('Monthly Fees')
                                ->schema([
                                    Repeater::make('monthly_fees')
                                        ->label('')
                                        ->schema([
                                            // Use Hidden (not hidden TextInput) so month/year keys dehydrate on save.
                                            Hidden::make('month'),
                                            Hidden::make('fee_amount'),
                                            Hidden::make('already_paid'),

                                            Checkbox::make('is_paid')
                                                ->label(function (Get $get) {
                                                    $month = $get('month') ?? '';
                                                    $feeAmount = $get('fee_amount') ?? '';

                                                    return $month.' (₹'.$feeAmount.')';
                                                })
                                                ->disabled(fn (Get $get) => $get('already_paid') ?? false),
                                        ])
                                        ->columns(1)
                                        ->grid(3)
                                        ->deletable(false)
                                        ->addable(false)
                                        ->reorderable(false)
                                        ->reactive(),
                                ]),

                            // Other Fees Section
                            Section::make('Other Fees')
                                ->schema([
                                    Repeater::make('other_fees')
                                        ->label('')
                                        ->schema([
                                            Hidden::make('fee_type'),
                                            Hidden::make('fee_amount'),
                                            Hidden::make('already_paid'),

                                            Checkbox::make('is_paid')
                                                ->label(function (Get $get) {
                                                    $feeType = $get('fee_type') ?? '';
                                                    $feeAmount = $get('fee_amount') ?? '';

                                                    return $feeType.' (₹'.$feeAmount.')';
                                                })
                                                ->inline(true)
                                                ->disabled(fn (Get $get) => $get('already_paid') ?? false),
                                        ])
                                        ->deletable(false)
                                        ->addable(false)
                                        ->columns(1)
                                        ->grid(2)
                                        ->reorderable(false)
                                        ->reactive(),
                                ]),
                        ]),
                    ])
                    ->footerActions([
                        // Calculate Total Button
                        Action::make('calculateTotal')
                            ->label('Calculate total')
                            ->action(fn (Get $get, Set $set) => FeePaymentForm::calculateTotal($get, $set)),
                    ])
                    ->hidden(fn ($get) => ! $get('student_id'))
                    ->columnSpanFull(),

                // SECTION 3: Fee Summary & Payment Details
                Section::make('Fee Summary')
                    ->schema([
                        TextInput::make('amount_payable')
                            ->prefixIcon('heroicon-o-currency-rupee')
                            ->label('Total Payable Amount')
                            ->placeholder('Calculated from selected fees')
                            ->readOnly(),

                        TextInput::make('discount')
                            ->label('Discount (if any)')
                            ->prefixIcon('heroicon-o-currency-rupee')
                            ->placeholder('Enter discount amount')
                            ->minValue(0)
                            ->afterStateUpdated(fn ($state, Get $get, Set $set) => $set('amount_paid', max(0, (float) ($get('amount_payable') ?? 0) + (float) ($get('penalty_paid') ?? 0) - (float) ($state ?? 0))))
                            ->live(onBlur: true)
                            ->numeric()
                            ->default(0)
                            ->reactive(),

                        TextInput::make('penalty_paid')
                            ->label('Penalty (if any)')
                            ->prefixIcon('heroicon-o-currency-rupee')
                            ->placeholder('Enter penalty amount')
                            ->minValue(0)
                            ->afterStateUpdated(fn ($state, Get $get, Set $set) => $set('amount_paid', max(0, (float) ($get('amount_payable') ?? 0) - (float) ($get('discount') ?? 0) + (float) ($state ?? 0))))
                            ->live(onBlur: true)
                            ->numeric()
                            ->default(0)
                            ->reactive(),

                        TextInput::make('amount_paid')
                            ->prefixIcon('heroicon-o-currency-rupee')
                            ->label('Final Amount to Pay')
                            ->placeholder('Calculated after discount and penalty')
                            ->readOnly()
                            ->reactive()
                            ->afterStateUpdated(
                                fn ($state, Get $get, Set $set) => $set('amount_paid', max(0, (float) ($get('amount_payable') ?? 0) - (float) ($get('discount') ?? 0)))
                            ),

                        DatePicker::make('payment_date')
                            ->label('Payment Date')
                            ->prefixIcon('heroicon-o-calendar')
                            ->placeholder('Select payment date')
                            ->default(now())
                            ->required(),

                        Select::make('payment_mode')
                            ->label('Payment Mode')
                            ->prefixIcon('heroicon-o-credit-card')
                            ->options([
                                'cash' => 'Cash',
                                'bank_transfer' => 'Bank Transfer',
                                'upi' => 'UPI',
                            ])
                            ->placeholder('Select payment mode')
                            ->required(),

                        Textarea::make('remarks')
                            ->label('Remarks')
                            ->placeholder('Enter remarks')
                            ->nullable()
                            ->columnSpan(2),
                    ])
                    ->columns(4)
                    ->hidden(fn ($get) => ! $get('student_id'))
                    ->columnSpanFull(),
            ]);
    }

    protected static function loadStudentDetails($studentId, Set $set)
    {
        if (! $studentId) {
            return;
        }

        $student = Student::find($studentId);
        if (! $student) {
            return;
        }

        $set('admission_number', $student->admission_number ?? '');
        $set('standard', $student->standard->name ?? '');
        $set('academic_year', $student->academicSession->name ?? '');

        $studentFeeAssignment = StudentFeeAssignment::query()
            ->where('student_id', $studentId)
            ->whereHas('classFeeStructure', function ($query) use ($student): void {
                $query
                    ->where('standard_id', $student->standard_id)
                    ->where('academic_session_id', $student->academic_session_id);
            })
            ->orderByDesc('id')
            ->first();

        if (! $studentFeeAssignment) {
            $studentFeeAssignment = StudentFeeAssignment::query()
                ->where('student_id', $studentId)
                ->orderByDesc('id')
                ->first();
        }

        if (! $studentFeeAssignment) {
            return;
        }

        $classFeeStructure = $studentFeeAssignment->classFeeStructure;
        if (! $classFeeStructure) {
            return;
        }

        $set('standard', $classFeeStructure->standard->name ?? ($student->standard->name ?? ''));
        $set('academic_year', $classFeeStructure->academicSession->name ?? ($student->academicSession->name ?? ''));
        $set('student_fee_assignment_id', $studentFeeAssignment->id);

        // Load Monthly Fees (academic year may span calendar years, e.g. May-26 … Apr-27)
        $academicSession = $classFeeStructure->academicSession;
        $sessionStart = Carbon::parse($academicSession->start_date)->startOfMonth();
        $sessionEnd = Carbon::parse($academicSession->end_date)->startOfMonth();
        $feeBreakdown = $classFeeStructure->fee_breakdown;

        $otherFees = [];
        $monthlyFee = 0;

        $paidOtherFees = self::paidOtherFeeKeys($studentFeeAssignment->payment_details['other_fees'] ?? []);
        $legacyOtherFeeUsage = [];

        if ($feeBreakdown) {
            foreach ($feeBreakdown as $feeBreakdownItem) {
                $frequency = (string) ($feeBreakdownItem['frequency'] ?? 'yearly');

                if ($frequency === 'monthly') {
                    $monthlyFee += $feeBreakdownItem['amount'];

                    continue;
                }

                $feeType = FeeType::find($feeBreakdownItem['fees_type_id']);

                if (! $feeType) {
                    continue;
                }

                $baseLabel = self::formatFeeTypeLabel($feeType->name);

                foreach (self::buildOtherFeeRows($baseLabel, (float) ($feeBreakdownItem['amount'] ?? 0), $frequency) as $feeRow) {
                    $isAlreadyPaid = in_array($feeRow['fee_type'], $paidOtherFees, true);

                    if ((! $isAlreadyPaid) && ($feeRow['fee_type'] !== $baseLabel) && in_array($baseLabel, $paidOtherFees, true)) {
                        $legacyOtherFeeUsage[$baseLabel] = ($legacyOtherFeeUsage[$baseLabel] ?? 0) + 1;
                        $isAlreadyPaid = $legacyOtherFeeUsage[$baseLabel] === 1;
                    }

                    $otherFees[] = [
                        'fee_type' => $feeRow['fee_type'],
                        'fee_amount' => $feeRow['fee_amount'],
                        'is_paid' => $isAlreadyPaid,
                        'already_paid' => $isAlreadyPaid,
                    ];
                }
            }
        }

        $paidMonths = $studentFeeAssignment->payment_details['paid_months'] ?? [];

        $months = [];
        for ($current = $sessionStart->copy(); $current->lte($sessionEnd); $current->addMonth()) {
            $monthKey = $current->format('M-y');
            $monthFullName = $current->format('F');
            $wasPaid = in_array($monthKey, $paidMonths, true)
                || in_array($monthFullName, $paidMonths, true);

            $months[] = [
                'month' => $monthKey,
                'fee_amount' => $monthlyFee,
                'is_paid' => $wasPaid,
                'already_paid' => $wasPaid,
            ];
        }

        $set('monthly_fees', $months);

        $set('other_fees', $otherFees);
    }

    /**
     * Calculate the total payable amount based on selected months & other fees.
     */
    protected static function calculateTotal(Get $get, Set $set)
    {
        $selectedMonths = collect($get('monthly_fees') ?? [])
            ->filter(fn (array $row) => filter_var($row['is_paid'] ?? false, FILTER_VALIDATE_BOOLEAN)
                && ! filter_var($row['already_paid'] ?? false, FILTER_VALIDATE_BOOLEAN))
            ->sum(fn (array $row) => (float) ($row['fee_amount'] ?? 0));
        $selectedOtherFees = collect($get('other_fees') ?? [])
            ->filter(fn (array $row) => filter_var($row['is_paid'] ?? false, FILTER_VALIDATE_BOOLEAN)
                && ! filter_var($row['already_paid'] ?? false, FILTER_VALIDATE_BOOLEAN))
            ->sum(fn (array $row) => (float) ($row['fee_amount'] ?? 0));

        $totalPayable = $selectedMonths + $selectedOtherFees;
        $set('amount_payable', $totalPayable);
        $set('amount_paid', max(0, $totalPayable - (float) ($get('discount') ?? 0)));
    }

    /**
     * Store selected fees data into JSON format inside `payment_details` column.
     */
    protected static function storePaymentDetails(array $data)
    {
        $data['payment_details'] = json_encode([
            'paid_months' => self::paidMonthKeysForNewPayment($data['monthly_fees'] ?? []),
            'other_fees' => self::paidOtherFeesForNewPayment($data['other_fees'] ?? []),
        ]);

        return $data;
    }

    /**
     * Month keys (e.g. May-26) selected for this payment only — excludes prior paid months.
     *
     * @param  array<int, array<string, mixed>>|null  $monthlyFees
     * @return array<int, string>
     */
    public static function paidMonthKeysForNewPayment(?array $monthlyFees): array
    {
        if (! $monthlyFees) {
            return [];
        }

        return collect($monthlyFees)
            ->filter(fn ($row) => is_array($row)
                && filter_var($row['is_paid'] ?? false, FILTER_VALIDATE_BOOLEAN)
                && ! filter_var($row['already_paid'] ?? false, FILTER_VALIDATE_BOOLEAN))
            ->pluck('month')
            ->filter(fn ($month) => filled($month))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $otherFees
     * @return array<string, float>
     */
    public static function paidOtherFeesForNewPayment(?array $otherFees): array
    {
        if (! $otherFees) {
            return [];
        }

        return collect($otherFees)
            ->filter(fn ($row) => is_array($row)
                && filter_var($row['is_paid'] ?? false, FILTER_VALIDATE_BOOLEAN)
                && ! filter_var($row['already_paid'] ?? false, FILTER_VALIDATE_BOOLEAN))
            ->mapWithKeys(fn (array $fee) => [($fee['fee_type'] ?? '') => (float) ($fee['fee_amount'] ?? 0)])
            ->filter(fn (float $amount, string $feeType) => filled($feeType))
            ->all();
    }

    /**
     * @param  array<string, mixed>|null  $otherFees
     * @return array<int, string>
     */
    protected static function paidOtherFeeKeys(?array $otherFees): array
    {
        if (! $otherFees) {
            return [];
        }

        return collect($otherFees)
            ->keys()
            ->filter(fn ($feeType) => filled($feeType))
            ->values()
            ->all();
    }

    protected static function formatFeeTypeLabel(string $feeTypeName): string
    {
        return Str::of($feeTypeName)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    /**
     * @return array<int, array{fee_type: string, fee_amount: float}>
     */
    protected static function buildOtherFeeRows(string $baseLabel, float $amount, string $frequency): array
    {
        $occurrenceCount = self::otherFeeOccurrenceCount($frequency);

        if ($occurrenceCount === 1) {
            return [[
                'fee_type' => $baseLabel,
                'fee_amount' => $amount,
            ]];
        }

        $frequencyLabel = self::otherFeeFrequencyLabel($frequency);

        return collect(range(1, $occurrenceCount))
            ->map(fn (int $occurrence): array => [
                'fee_type' => "{$baseLabel} ({$frequencyLabel} {$occurrence}/{$occurrenceCount})",
                'fee_amount' => $amount,
            ])
            ->all();
    }

    protected static function otherFeeOccurrenceCount(string $frequency): int
    {
        return match ($frequency) {
            'quarterly', 'quaterly' => 4,
            'half_yearly' => 2,
            default => 1,
        };
    }

    protected static function otherFeeFrequencyLabel(string $frequency): string
    {
        return match ($frequency) {
            'quarterly', 'quaterly' => 'Quarterly',
            'half_yearly' => 'Half yearly',
            default => 'Yearly',
        };
    }

    public static function formatPaymentMode(?string $paymentMode): string
    {
        return match ($paymentMode) {
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'upi' => 'UPI',
            'other' => 'Other',
            default => filled($paymentMode) ? Str::of($paymentMode)->replace('_', ' ')->title()->toString() : '-',
        };
    }
}
