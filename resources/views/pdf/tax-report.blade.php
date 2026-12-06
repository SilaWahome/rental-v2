<!DOCTYPE html>
<html>
<head>
    <title>Tax Report - {{ $month }}/{{ $year }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { text-align: center; font-size: 10px; margin-top: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary { float: right; width: 300px; }
        .summary table td { border: none; }
        .summary .total { font-weight: bold; font-size: 14px; }
        .highlight { color: #2c3e50; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @if($settings->logo)
            <img src="{{ public_path('storage/' . $settings->logo) }}" height="50">
        @endif
        <h2>{{ $settings->company_name }}</h2>
        <h3>Monthly Revenue & Tax Report</h3>
        <p>Period: {{ $month }}/{{ $year }} | Generated at: {{ $timestamp }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tenant</th>
                <th>House</th>
                <th>Location</th>
                <th>Expected (Rent)</th>
                <th>Actual Paid</th>
                <th>Excess/Balance</th>
                <th>Comments</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                <tr>
                    <td>{{ $record->tenant->name }}</td>
                    <td>{{ $record->tenant->house->house_number }}</td>
                    <td>{{ $record->tenant->house->location->name }}</td>
                    <td>{{ number_format($record->amount, 2) }}</td>
                    <td>{{ number_format($record->total_paid, 2) }}</td>
                    <td class="{{ ($record->total_paid - $record->amount) >= 0 ? '' : 'highlight' }}">
                        {{ number_format($record->total_paid - $record->amount, 2) }}
                    </td>
                    <td>{{ $record->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@php
    $currency = $settings->currency ?? 'USh';
    $isKenyan = strtoupper($currency) === 'KES';
    $taxRateText = $tax_type === 'individual' ? ($isKenyan ? '7.5%' : '12%') : '30%';
@endphp
    <div class="summary">
        <table>
            <tr>
                <td>Total Expected:</td>
                <td>{{ number_format($records->sum('amount'), 2) }} {{ $currency }}</td>
            </tr>
            <tr>
                <td>Total Actually Collected:</td>
                <td><span class="total">{{ number_format($total_collected, 2) }} {{ $currency }}</span></td>
            </tr>
            <tr>
                <td>Tax Resident Status:</td>
                <td>{{ ucfirst($tax_type) }}</td>
            </tr>
            @if($tax_type === 'individual')
                @if(!$isKenyan)
                    <tr>
                        <td>Monthly Threshold:</td>
                        <td>- {{ number_format(2820000 / 12, 2) }} {{ $currency }}</td>
                    </tr>
                @endif
            @else
                <tr>
                    <td>Total Expenses:</td>
                    <td>{{ number_format($expenses, 2) }} {{ $currency }}</td>
                </tr>
                <tr>
                    <td>Deductible (Cap 50%):</td>
                    <td>- {{ number_format(max(0, $total_collected - $taxable_income), 2) }} {{ $currency }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="2"><hr></td>
            </tr>
            <tr>
                <td>Chargeable Income:</td>
                <td>{{ number_format($taxable_income, 2) }} {{ $currency }}</td>
            </tr>
            <tr class="total">
                <td>Rental Income Tax ({{ $taxRateText }}):</td>
                <td>{{ number_format($tax_amount, 2) }} {{ $currency }}</td>
            </tr>
        </table>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <p>This is a system generated report by {{ $settings->company_name }}</p>
    </div>
</body>
</html>
