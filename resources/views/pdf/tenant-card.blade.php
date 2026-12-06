<!DOCTYPE html>
<html>
<head>
    <title>Tenant ID Card - {{ $tenant->name }}</title>
    <style>
        @page { size: a6 portrait; margin: 0; }
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; background-color: #070b19; color: white; -webkit-print-color-adjust: exact; }
        .card { width: 100%; height: 100%; padding: 25px; box-sizing: border-box; position: relative; }
        .header { margin-bottom: 15px; height: 35px; }
        .logo-box { background-color: #d4af37; width: 35px; height: 35px; border-radius: 8px; display: inline-block; text-align: center; }
        .status { float: right; background-color: rgba(16, 185, 129, 0.2); color: #10b981; padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; text-transform: uppercase; border: 1px solid rgba(16, 185, 129, 0.3); line-height: 1.2; margin-top: 5px; }
        .photo { width: 120px; height: 160px; border-radius: 15px; object-fit: cover; border: 4px solid rgba(255, 255, 255, 0.05); margin-bottom: 15px; display: inline-block; }
        .name { font-size: 22px; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: -1px; line-height: 1.1; }
        .location { color: #d4af37; font-size: 12px; margin-top: 4px; font-weight: 600; }
        .info-grid { border-top: 1px solid rgba(255, 255, 255, 0.1); border-bottom: 1px solid rgba(255, 255, 255, 0.1); margin: 15px 0; padding: 12px 0; }
        .info-row { margin-bottom: 8px; }
        .info-row:last-child { margin-bottom: 0; }
        .label { font-size: 8px; color: #6b7280; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 2px; }
        .value { font-size: 13px; font-weight: bold; }
        .id-number { color: #d4af37; font-family: monospace; font-size: 11px; font-weight: bold; }
        .footer-logo { position: absolute; bottom: 25px; right: 25px; width: 35px; height: 35px; opacity: 0.8; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="logo-box"></div>
            <div class="status">{{ $tenant->status ?? 'Active' }}</div>
        </div>

        <div style="text-align: center;">
            @if($tenant->photo)
                <img src="{{ storage_path('app/public/' . $tenant->photo) }}" class="photo">
            @else
                <div class="photo" style="background-color: #0a1024;"></div>
            @endif
        </div>

        <div style="text-align: left;">
            <h1 class="name">{{ $tenant->name }}</h1>
            <div class="location">{{ $tenant->house?->location?->name ?? 'Global Portfolio' }}</div>
        </div>

        <div class="info-grid">
            <div class="info-row">
                <span class="label">Portfolio ID</span>
                <span class="value">#{{ str_pad($tenant->id, 3, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="label">Assigned Unit</span>
                <span class="value">Suite {{ $tenant->house?->house_number ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="label">Resident Ref</span>
                <span class="id-number">{{ strtoupper(substr($tenant->id_number ?: $tenant->id, 0, 16)) }}</span>
            </div>
        </div>

        @if($settings && $settings->logo)
            <img src="{{ storage_path('app/public/' . $settings->logo) }}" class="footer-logo">
        @endif
    </div>
</body>
</html>
