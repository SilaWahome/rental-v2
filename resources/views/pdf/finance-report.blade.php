<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Finance Report {{ $year }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #f97316; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { max-width: 150px; }
        .company-name { font-size: 24px; font-bold; color: #f97316; margin-top: 10px; }
        .report-title { font-size: 18px; margin-top: 5px; color: #666; }
        .stats-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .stats-table td { padding: 15px; border: 1px solid #eee; }
        .label { font-size: 12px; color: #888; text-transform: uppercase; }
        .value { font-size: 18px; font-weight: bold; margin-top: 5px; }
        .section-title { font-size: 16px; font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; }
        .tax-table { width: 100%; }
        .tax-table td { padding: 8px 0; }
        .tax-row-label { color: #555; }
        .tax-row-value { text-align: right; font-weight: bold; }
        .total-due { font-size: 20px; color: #dc2626; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #aaa; padding-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        @if($setting && $setting->logo)
            {{-- Note: dompdf often needs absolute paths for local images --}}
            {{-- For simplicity in this demo, we just use company name --}}
        @endif
        <div class="company-name">{{ $setting->company_name ?? 'Luxe Homes Management' }}</div>
        <div class="report-title">Finance Report - {{ $period_label }}</div>
        <div style="font-size: 12px; color: #888;">{{ $setting->address ?? '' }} | {{ $setting->phone ?? '' }}</div>
    </div>

@php
    $currency = $setting->currency ?? 'USh';
    $isKenyan = strtoupper($currency) === 'KES';
    $taxType = $setting->tax_type ?? 'individual';
    $taxRateText = $taxType === 'individual' ? ($isKenyan ? '7.5%' : '12%') : '30%';
@endphp

    <table class="stats-table">
        <tr>
            <td>
                <div class="label">Gross Rent Collected</div>
                <div class="value" style="color: #16a34a;">{{ $currency }} {{ number_format($gross_rent_collected, 2) }}</div>
            </td>
            <td>
                <div class="label">Total Expenses</div>
                <div class="value" style="color: #dc2626;">{{ $currency }} {{ number_format($expenses, 2) }}</div>
            </td>
            <td>
                <div class="label">Net Profit (Pre-tax)</div>
                <div class="value" style="color: #f97316;">{{ $currency }} {{ number_format($net_profit, 2) }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Tax Summary ({{ $taxType === 'individual' ? 'Individual Rental Tax' : 'Company Rental Tax' }})</div>
    <table class="tax-table">
        @if($taxType === 'individual')
            @if(!$isKenyan)
                <tr>
                    <td class="tax-row-label">Annual Tax-Free Threshold</td>
                    <td class="tax-row-value">{{ $currency }} 2,820,000</td>
                </tr>
            @endif
        @else
            <tr>
                <td class="tax-row-label">Total Expenses</td>
                <td class="tax-row-value">{{ $currency }} {{ number_format($expenses, 2) }}</td>
            </tr>
            <tr>
                <td class="tax-row-label">Deductible Expenses (Cap 50%)</td>
                <td class="tax-row-value">- {{ $currency }} {{ number_format(max(0, $gross_rent_collected - $taxable_income), 2) }}</td>
            </tr>
        @endif
        <tr>
            <td class="tax-row-label">Taxable Income</td>
            <td class="tax-row-value">{{ $currency }} {{ number_format($taxable_income, 2) }}</td>
        </tr>
        <tr>
            <td class="tax-row-label" style="font-size: 18px;">Total Tax Due ({{ $taxRateText }})</td>
            <td class="tax-row-value total-due">{{ $currency }} {{ number_format($tax_due, 2) }}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-size: 11px; color: #888; padding-top: 10px;">
                Band Applied: {{ $tax_band_applied }}
            </td>
        </tr>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F j, Y, g:i a') }} | Luxe Homes Management System
    </div>
</body>
</html>
