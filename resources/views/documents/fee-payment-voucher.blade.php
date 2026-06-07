<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Fee Payment Voucher</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #000;
            font-size: 10px;
            line-height: 1.35;
            margin: 0;
            padding: 14px 16px;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .school-name {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 2px;
        }

        .school-meta {
            font-size: 9px;
            margin: 1px 0;
        }

        .document-title {
            margin-top: 6px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .voucher-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 9px;
        }

        .voucher-meta td {
            padding: 2px 0;
            vertical-align: top;
        }

        .section-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .section-row > td {
            width: 50%;
            vertical-align: top;
            border: 1px solid #000;
            padding: 0;
        }

        .section-row > td + td {
            border-left: none;
        }

        .section-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 4px 6px;
            border-bottom: 1px solid #000;
            background: #fff;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 2px 6px;
            vertical-align: top;
            font-size: 9px;
        }

        .details-table .label {
            width: 42%;
            font-weight: bold;
        }

        .fees-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .fees-table th,
        .fees-table td,
        .summary-table td {
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 9px;
        }

        .fees-table th {
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .summary-table .label {
            font-weight: bold;
            width: 75%;
        }

        .summary-table tr.total td {
            font-weight: bold;
            font-size: 10px;
        }

        .section-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 4px;
            letter-spacing: 0.3px;
        }

        .footer {
            margin-top: 8px;
            padding-top: 6px;
            border-top: 1px solid #000;
            font-size: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">{{ $school['name'] }}</div>

        @if(filled($school['tagline']))
            <div class="school-meta">{{ $school['tagline'] }}</div>
        @endif

        @if(filled($school['address']))
            <div class="school-meta">{{ $school['address'] }}</div>
        @endif

        @php
            $contactParts = array_filter([
                filled($school['phone']) ? 'Ph: '.$school['phone'] : null,
                filled($school['email']) ? 'Email: '.$school['email'] : null,
                filled($school['website']) ? $school['website'] : null,
                filled($school['school_code']) ? 'Code: '.$school['school_code'] : null,
            ]);
        @endphp

        @if(count($contactParts) > 0)
            <div class="school-meta">{{ implode(' | ', $contactParts) }}</div>
        @endif

        <div class="document-title">Fee Payment Voucher</div>
    </div>

    <table class="voucher-meta">
        <tr>
            <td><strong>Voucher No:</strong> {{ $voucher['number'] }}</td>
            <td style="text-align: center;"><strong>Payment Date:</strong> {{ $payment['date'] ?? '-' }}</td>
            <td style="text-align: right;"><strong>Status:</strong> {{ $payment['status'] ?? '-' }}</td>
        </tr>
    </table>

    <table class="section-row">
        <tr>
            <td>
                <div class="section-title">Student Details</div>
                <table class="details-table">
                    <tr>
                        <td class="label">Name</td>
                        <td>{{ $student['name'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Admission No.</td>
                        <td>{{ $student['admission_number'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Standard</td>
                        <td>{{ $student['standard'] ?? '-' }}@if(filled($student['division'])) / {{ $student['division'] }}@endif</td>
                    </tr>
                    <tr>
                        <td class="label">Academic Session</td>
                        <td>{{ $student['academic_session'] ?? '-' }}</td>
                    </tr>
                    @if(filled($student['parent_name']) || filled($student['parent_contact']))
                        <tr>
                            <td class="label">Parent / Contact</td>
                            <td>
                                {{ $student['parent_name'] ?? '-' }}
                                @if(filled($student['parent_contact']))
                                    ({{ $student['parent_contact'] }})
                                @endif
                            </td>
                        </tr>
                    @endif
                </table>
            </td>
            <td>
                <div class="section-title">Payment Details</div>
                <table class="details-table">
                    <tr>
                        <td class="label">Payment Mode</td>
                        <td>{{ $payment['mode'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Transaction Ref.</td>
                        <td>{{ filled($payment['transaction_reference']) ? $payment['transaction_reference'] : '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Recorded By</td>
                        <td>{{ $payment['recorded_by'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Generated</td>
                        <td>{{ $voucher['generated_at'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-label">Fees Paid</div>

    @if(count($fee_items) > 0)
        <table class="fees-table">
            <thead>
                <tr>
                    <th style="width: 6%;">#</th>
                    <th>Description</th>
                    <th style="width: 18%;" class="amount">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fee_items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['description'] }}</td>
                        <td class="amount">{{ number_format($item['amount'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="margin: 0 0 8px; font-size: 9px;">No fee line items recorded.</p>
    @endif

    <table class="summary-table">
        <tr>
            <td class="label">Amount Payable</td>
            <td class="amount">₹ {{ number_format($summary['amount_payable'], 2) }}</td>
        </tr>
        <tr>
            <td class="label">Discount</td>
            <td class="amount">₹ {{ number_format($summary['discount'], 2) }}</td>
        </tr>
        <tr>
            <td class="label">Penalty Paid</td>
            <td class="amount">₹ {{ number_format($summary['penalty_paid'], 2) }}</td>
        </tr>
        <tr class="total">
            <td class="label">Total Amount Paid</td>
            <td class="amount">₹ {{ number_format($summary['amount_paid'], 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        @if(filled($school['footer_note']))
            {{ $school['footer_note'] }} —
        @endif
        Computer-generated fee payment voucher — {{ $school['name'] }}
    </div>
</body>
</html>
