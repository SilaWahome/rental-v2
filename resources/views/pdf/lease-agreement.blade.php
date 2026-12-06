<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lease Agreement - {{ $tenant->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #D4AF37; /* Gold accent */
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a1a;
            text-transform: uppercase;
        }
        .company-info {
            font-size: 12px;
            color: #666;
        }
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            text-decoration: underline;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
            background: #f4f4f4;
            padding: 5px 10px;
            border-left: 4px solid #D4AF37;
        }
        .content {
            text-align: justify;
        }
        .footer {
            margin-top: 50px;
            border-top: 1px solid #eee;
            padding-top: 20px;
            font-size: 12px;
            color: #888;
            text-align: center;
        }
        .signature-table {
            width: 100%;
            margin-top: 50px;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-top: 40px;
        }
        .passport-photo {
            position: absolute;
            top: 40px;
            left: 40px;
            width: 100px;
            height: 100px;
            border: 1px solid #ddd;
            object-fit: cover;
        }
    </style>
</head>
<body>
    @if($tenant && $tenant->photo)
        <img src="{{ public_path('storage/' . $tenant->photo) }}" class="passport-photo">
    @endif

    <div class="header">
        @if($settings && $settings->logo)
            <img src="{{ public_path('storage/' . $settings->logo) }}" class="logo">
        @endif
        <div class="company-name">{{ $settings->company_name ?? 'LUXEHOMES MANAGEMENT' }}</div>
        <div class="company-info">
            {{ $settings->address ?? 'P.O. Box 123, Kampala, Uganda' }}<br>
            Phone: {{ $settings->phone ?? '+256 700 000 000' }} | Email: {{ $settings->email ?? 'info@luxehomes.com' }}
        </div>
    </div>

    <div class="title">RESIDENTIAL LEASE AGREEMENT</div>

    <div class="section">
        <div class="section-title">1. PARTIES</div>
        <div class="content">
            This Lease Agreement is made on this date <strong>{{ \Carbon\Carbon::parse($tenant->date_admitted)->format('jS F, Y') }}</strong>, 
            between <strong>{{ $tenant->lease_provider == 'Agency' ? ($settings->company_name ?? 'LUXEHOMES') : 'The Property Owner' }}</strong> (hereinafter referred to as the 'Landlord/Lessor') 
            and <strong>{{ $tenant->name }}</strong> (hereinafter referred to as the 'Tenant/Lessee').
        </div>
    </div>

    <div class="section">
        <div class="section-title">2. PROPERTY</div>
        <div class="content">
            The Landlord agrees to lease to the Tenant the following premises: 
            <strong>House Number: {{ $tenant->house->house_number ?? 'N/A' }}</strong>, 
            located at <strong>{{ $tenant->house->location->name ?? 'Primary Location' }}</strong>.
        </div>
    </div>

    <div class="section">
        <div class="section-title">3. TERM & RENT</div>
        <div class="content">
            The lease commences on <strong>{{ \Carbon\Carbon::parse($tenant->date_admitted)->format('jS F, Y') }}</strong>. 
            The Tenant agrees to pay a monthly rent of <strong>{{ $settings->currency ?? '$' }} {{ number_format($tenant->house->rent ?? 0, 2) }}</strong>, 
            payable by the 5th of every month.
        </div>
    </div>

    <div class="section">
        <div class="section-title">4. TERMS AND CONDITIONS</div>
        <div class="content">
            <ul>
                <li>The Tenant shall maintain the property in clean and sanitary condition.</li>
                <li>The Tenant shall not carry out any illegal activities on the premises.</li>
                <li>Sub-letting of the premises is strictly prohibited without written consent from the Landlord.</li>
                <li>Upon termination, the Tenant shall return the property in its original state, factoring in normal wear and tear.</li>
            </ul>
        </div>
    </div>

    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-line"></div>
                <strong>Landlord / Agent Signature</strong>
            </td>
            <td style="text-align: right;">
                <div class="signature-line" style="margin-left: auto;"></div>
                <strong>Tenant Signature</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Generated by LUXEHOMES Management System &copy; {{ date('Y') }}
    </div>
</body>
</html>
