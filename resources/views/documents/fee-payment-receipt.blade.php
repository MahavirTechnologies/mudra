<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fee Receipt — {{ $receipt['number'] }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.2;
        }

        .receipt {
            width: 72mm;
            max-width: 72mm;
            margin: 0 auto;
            padding: 4mm 2mm;
        }

        .center {
            text-align: center;
        }

        .school-name {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .title {
            font-weight: bold;
            margin-top: 4px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 4px;
            margin-bottom: 1px;
        }

        .row .label {
            flex: 0 1 auto;
            min-width: 0;
        }

        .row .value {
            flex: 0 1 auto;
            text-align: right;
            word-break: break-word;
        }

        .total {
            font-weight: bold;
            margin-top: 2px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 4px;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 2mm;
            }

            html, body {
                width: 80mm;
            }

            .receipt {
                width: 100%;
                max-width: 100%;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center">
            <div class="school-name">{{ $school['name'] }}</div>
            @if(filled($school['phone']))
                <div>Ph: {{ $school['phone'] }}</div>
            @endif
            <div class="title">FEE RECEIPT</div>
        </div>

        <div class="divider"></div>

        <div class="row">
            <span class="label">Rcpt No</span>
            <span class="value">{{ $receipt['number'] }}</span>
        </div>
        <div class="row">
            <span class="label">Date</span>
            <span class="value">{{ $payment['date'] ?? '-' }} {{ $receipt['time'] }}</span>
        </div>

        <div class="divider"></div>

        <div class="row">
            <span class="label">Student</span>
            <span class="value">{{ $student['name'] ?? '-' }}</span>
        </div>
        <div class="row">
            <span class="label">Adm No</span>
            <span class="value">{{ $student['admission_number'] ?? '-' }}</span>
        </div>
        <div class="row">
            <span class="label">Standard</span>
            <span class="value">{{ $student['standard'] ?? '-' }}</span>
        </div>

        <div class="divider"></div>

        @foreach($fee_items as $item)
            <div class="row">
                <span class="label">{{ $item['description'] }}</span>
                <span class="value">{{ $item['amount_formatted'] }}</span>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="row">
            <span class="label">Subtotal</span>
            <span class="value">{{ $summary['amount_payable_formatted'] }}</span>
        </div>
        @if($summary['discount'] > 0)
            <div class="row">
                <span class="label">Discount</span>
                <span class="value">{{ $summary['discount_formatted'] }}</span>
            </div>
        @endif
        @if($summary['penalty_paid'] > 0)
            <div class="row">
                <span class="label">Penalty</span>
                <span class="value">{{ $summary['penalty_paid_formatted'] }}</span>
            </div>
        @endif
        <div class="row total">
            <span class="label">PAID</span>
            <span class="value">{{ $summary['amount_paid_formatted'] }}</span>
        </div>

        <div class="divider"></div>

        <div class="row">
            <span class="label">Mode</span>
            <span class="value">{{ $payment['mode'] ?? '-' }}</span>
        </div>
        @if(filled($payment['transaction_reference']))
            <div class="row">
                <span class="label">Ref</span>
                <span class="value">{{ $payment['transaction_reference'] }}</span>
            </div>
        @endif
        @if(filled($payment['recorded_by']))
            <div class="row">
                <span class="label">By</span>
                <span class="value">{{ $payment['recorded_by'] }}</span>
            </div>
        @endif

        <div class="divider"></div>

        <div class="footer">
            @if(filled($school['footer_note']))
                {{ $school['footer_note'] }}<br>
            @endif
            Thank you
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.focus();
            window.print();
        });

        window.addEventListener('afterprint', function () {
            window.close();
        });
    </script>
</body>
</html>
