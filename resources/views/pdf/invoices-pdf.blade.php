@php
    $currency = \App\Models\Setting::first()?->currency ?? 'USh';
@endphp
<!DOCTYPE html>
<html>
<head>
    <title>Invoice Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #444; padding-bottom: 10px; margin-bottom: 20px; }
        .company-name { font-size: 20px; font-weight: bold; color: #1a56db; margin-bottom: 5px; }
        .report-title { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
        
        .info-section { margin-bottom: 20px; width: 100%; }
        .info-box { width: 48%; display: inline-block; vertical-align: top; }
        .info-label { font-weight: bold; color: #666; width: 100px; display: inline-block; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; color: #444; text-transform: uppercase; font-size: 10px; }
        
        .filters-table { margin-bottom: 20px; }
        .filters-table th { width: 150px; background-color: #edf2f7; }
        
        .amount { text-align: right; font-family: monospace; }
        .total-row { font-weight: bold; background-color: #f8f9fa !important; }
        
        .status-paid { color: #057a55; font-weight: bold; }
        .status-unpaid { color: #c81e1e; font-weight: bold; }
        .status-partial { color: #9f580a; font-weight: bold; }
        
        .footer { position: fixed; bottom: -30px; left: 0; right: 0; font-size: 9px; text-align: center; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">LUXE HOMES MANAGEMENT SYSTEM</div>
        <div class="report-title">INVOICE EXPORT REPORT</div>
        <div>Generated on: {{ now()->format('d M Y, H:i') }}</div>
    </div>

    <div class="info-section">
        <div class="info-box">
            <div class="report-title">Report Summary</div>
            <div><span class="info-label">Reference:</span> {{ $tenant_name ?? 'All Tenants' }}</div>
            <div><span class="info-label">Format:</span> PDF Document</div>
            <div><span class="info-label">Record Count:</span> {{ $records->count() }}</div>
        </div>
        <div class="info-box" style="text-align: right;">
            <div class="report-title">Total Amount</div>
            <div style="font-size: 18px; font-weight: bold; color: #1a56db;">{{ $currency }} {{ number_format($records->sum('amount'), 2) }}</div>
        </div>
    </div>

    @if(count($filters) > 0)
    <div class="filters-table">
        <div style="font-weight: bold; margin-bottom: 5px;">Applied Filters:</div>
        <table>
            @foreach($filters as $label => $value)
                <tr>
                    <th>{{ $label }}</th>
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Invoice ID</th>
                <th>Tenant Name</th>
                <th>Month/Year</th>
                <th>Status</th>
                <th>Created Date</th>
                <th style="text-align: right;">Amount ({{ $currency }})</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                <tr>
                    <td>INV-{{ str_pad($record->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $record->tenant?->name ?? 'N/A' }}</td>
                    <td>{{ $record->month }}/{{ $record->year }}</td>
                    <td class="status-{{ $record->status }}">{{ ucfirst($record->status) }}</td>
                    <td>{{ $record->created_at->format('d/m/Y') }}</td>
                    <td class="amount">{{ number_format($record->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" style="text-align: right;">GRAND TOTAL:</td>
                <td class="amount">{{ $currency }} {{ number_format($records->sum('amount'), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Luxe Homes Management System - Official Invoice Export - Page <span class="pagenum"></span>
    </div>
</body>
</html>
