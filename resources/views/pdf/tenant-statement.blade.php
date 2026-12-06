<!DOCTYPE html>
<html>
<head>
    <title>Tenant Statement - {{ $invoice->tenant?->name ?? 'Tenant' }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; }
        .header { text-align: center; margin-bottom: 30px; }
        .info-section { margin-bottom: 20px; }
        .info-section table { width: 100%; border: none; }
        .info-section td { padding: 5px; border: none; }
        .main-table { width: 100%; border-collapse: collapse; }
        .main-table th, .main-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .main-table th { background-color: #f9f9f9; }
        .highlight-box { background: #f0f4f8; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .status { font-weight: bold; text-transform: uppercase; }
        .excess { color: #27ae60; font-weight: bold; }
        .deficit { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @if($settings->logo)
            <img src="{{ public_path('storage/' . $settings->logo) }}" height="60">
        @endif
        <h2>{{ $settings->company_name }}</h2>
        <h3>Financial Statement</h3>
    </div>

    <div class="info-section">
        <table>
            <tr>
                <td width="50%">
                    <strong>Tenant:</strong> {{ $invoice->tenant?->name ?? 'N/A' }}<br>
                    <strong>Email:</strong> {{ $invoice->tenant?->email ?? 'N/A' }}<br>
                    <strong>House:</strong> {{ $invoice->tenant?->house?->house_number ?? 'N/A' }} ({{ $invoice->tenant?->house?->location?->name ?? 'N/A' }})
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Date:</strong> {{ date('F Y', strtotime($invoice->year . '-' . $invoice->month . '-01')) }}<br>
                    <strong>Generated:</strong> {{ $timestamp }}
                </td>
            </tr>
        </table>
    </div>

    @php
        $utilities = $invoice->getUtilities();
        $totalDue = $invoice->amount + ($utilities?->total_amount ?? 0);
        $diff = $invoice->total_paid - $totalDue;
    @endphp

    <table class="main-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th style="text-align: right;">Amount Due (Expected)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Rent for {{ date('F Y', strtotime($invoice->year . '-' . $invoice->month . '-01')) }}</td>
                <td style="text-align: right;">{{ number_format($invoice->amount, 2) }} {{ $settings->currency ?? 'USh' }}</td>
            </tr>
            @if($utilities && $utilities->total_amount > 0)
                @if($utilities->garbage_fee > 0)
                <tr>
                    <td>Garbage Fee</td>
                    <td style="text-align: right;">{{ number_format($utilities->garbage_fee, 2) }} {{ $settings->currency ?? 'USh' }}</td>
                </tr>
                @endif
                @php $waterFee = $utilities->total_amount - $utilities->garbage_fee; @endphp
                @if($waterFee > 0)
                <tr>
                    <td>Water Fee (Usage: {{ max(0, $utilities->water_end_units - $utilities->water_start_units) }} units @ {{ number_format($utilities->water_rate, 2) }})</td>
                    <td style="text-align: right;">{{ number_format($waterFee, 2) }} {{ $settings->currency ?? 'USh' }}</td>
                </tr>
                @endif
            @endif
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td>Total Expected</td>
                <td style="text-align: right;">{{ number_format($totalDue, 2) }} {{ $settings->currency ?? 'USh' }}</td>
            </tr>
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td>Total Paid</td>
                <td style="text-align: right;">{{ number_format($invoice->total_paid, 2) }} {{ $settings->currency ?? 'USh' }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="highlight-box">
        <table style="width: 100%; border: none;">
            <tr>
                <td><strong>Current Status:</strong></td>
                <td class="status">{{ $invoice->status }}</td>
            </tr>
            <tr>
                <td><strong>
                    @if($diff >= 0) Excess Payment / Advance: @else Outstanding Balance: @endif
                </strong></td>
                <td class="{{ $diff >= 0 ? 'excess' : 'deficit' }}">
                    {{ number_format(abs($diff), 2) }} {{ $settings->currency ?? 'USh' }}
                </td>
            </tr>
            <tr>
                <td><strong>Notes / Explanation:</strong></td>
                <td>{{ $invoice->notes ?: 'No additional notes.' }}</td>
            </tr>
        </table>
    </div>

    <p style="margin-top: 30px;">
        @if($diff > 0)
            Thank you for paying in advance. The excess of <strong>{{ number_format($diff, 2) }} {{ $settings->currency ?? 'USh' }}</strong> has been recorded in our finances and will be applied to your future obligations.
        @elseif($diff == 0)
            Thank you for your complete payment.
        @else
            Please ensure the remaining balance of <strong>{{ number_format(abs($diff), 2) }} {{ $settings->currency ?? 'USh' }}</strong> is cleared at your earliest convenience.
        @endif
    </p>

    <div style="margin-top: 40px; text-align: center; color: #999; font-size: 11px;">
        <p>Contact us at {{ $settings->email }} or {{ $settings->phone }} for any queries.</p>
        <p>&copy; {{ date('Y') }} {{ $settings->company_name }}. All rights reserved.</p>
    </div>
</body>
</html>
