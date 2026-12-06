<?php
/**
 * LUXEHOMES User Guide — PowerPoint Generator
 * Generates a .pptx file from scratch using PHP ZipArchive + OOXML.
 */

$outputFile = __DIR__ . '/LUXEHOMES_User_Guide.pptx';
$imagesDir  = __DIR__ . '/images';

// ─── Slide Definitions ────────────────────────────────────────────────────────
$slides = [
    // Title slide
    [
        'layout' => 'title',
        'title'  => 'LUXEHOMES',
        'body'   => "Premium Property Management Suite\n\nComplete User Guide & Documentation\nVersion 1.0 — July 2026",
        'image'  => null,
    ],
    // Overview
    [
        'layout' => 'section',
        'title'  => '1. System Overview',
        'body'   => "LUXEHOMES is a premium property management platform providing:\n\n• Property & Location Management\n• Full Tenant Lifecycle Management\n• Financial Tracking (Invoices, Payments, Expenses)\n• Water & Garbage Utility Billing\n• Real-time Tenant Chat / Messaging\n• Financial Reports & Tax Calculations\n• PDF Exports (Receipts, Statements, ID Cards)\n• Audit Logging & Security Monitoring",
        'image'  => null,
    ],
    // Portals
    [
        'layout' => 'section',
        'title'  => 'System Portals',
        'body'   => "The system has three main access portals:\n\n• Admin Concierge (/admin)\n   Full management dashboard for administrators\n\n• Tenant Portal (/tenant)\n   Self-service hub for residents\n\n• SaaS Panel (/saas)\n   Super-admin for multi-tenant management",
        'image'  => null,
    ],
    // Login
    [
        'layout' => 'content',
        'title'  => '2. Login & Authentication',
        'body'   => "How to log in:\n\n1. Navigate to /auth/admin-login\n2. Enter your email (e.g. admin@luxehomes.com)\n3. Enter your password\n4. Click \"Sign In\"\n5. You'll be redirected to the Admin Dashboard\n\nSecurity: Failed login attempts are recorded in Audit Logs.\n\nTenant Login: Tenants use /auth/tenant-login with credentials provided by admin.",
        'image'  => '01_login_page.png',
    ],
    // Dashboard
    [
        'layout' => 'content',
        'title'  => '3. Admin Dashboard',
        'body'   => "The dashboard shows at a glance:\n\n• Personalized greeting (time-based + holidays)\n• Total Houses — All properties in system\n• Vacant Houses — Available for rent\n• Registered Hosts — Signed-up owners\n• Expected Income — Monthly rent projections\n• Rent Collected — Actual collections this month\n• Rent Collection Chart (bar chart)\n• Top Locations Earnings widget",
        'image'  => '02_admin_dashboard.png',
    ],
    // Dashboard Point A/B
    [
        'layout' => 'section',
        'title'  => 'Dashboard — What Happens When...',
        'body'   => "Point A — Monitoring Occupancy:\nYou can instantly see the ratio of occupied vs. vacant houses. If \"Vacant Houses\" is high, it signals you need to market those properties or adjust pricing.\n\nPoint B — Tracking Collections:\nComparing \"Expected Income\" vs. \"Rent Collected\" reveals collection efficiency. If collected amount is significantly lower, you need to follow up on unpaid invoices.",
        'image'  => null,
    ],
    // Locations
    [
        'layout' => 'content',
        'title'  => '4.1 Locations',
        'body'   => "Locations represent physical areas or estates.\n\nHow to use:\n1. Go to Property Management → Locations\n2. Click \"New Location\"\n3. Enter Name and Address\n4. Click Save\n\nPoint A — Adding a Location:\nAll houses can be assigned to this location. Financial reports can be filtered by location.\n\nPoint B — Editing/Deleting:\nEditing updates the name everywhere. Deleting requires no houses assigned.",
        'image'  => '05_locations_page.png',
    ],
    // Rental Units
    [
        'layout' => 'content',
        'title'  => '4.2 Rental Units (Houses)',
        'body'   => "Manage individual rental units within locations.\n\nHow to use:\n1. Go to Property Management → Rentals\n2. Click \"New Rental Unit\"\n3. Fill in: House Number, Location, Rent, Type, Status\n4. Click Save\n\nPoint A — Marking \"Occupied\":\nHouse is included in Expected Income calculations.\n\nPoint B — Marking \"Vacant\":\nRemoved from revenue projections, counted in Vacant Houses stat.",
        'image'  => '04_rentals_management.png',
    ],
    // Tenants
    [
        'layout' => 'content',
        'title'  => '4.3 Tenants',
        'body'   => "Full tenant lifecycle management.\n\nHow to use:\n1. Go to Property Management → Tenants\n2. Click \"New Tenant\"\n3. Fill in: Name, Phone, Email, ID Number,\n   House Assignment, Next of Kin details\n4. Click Save\n\nPoint A — Assigning to a house:\nHouse becomes occupied. Tenant can log into Tenant Portal.\n\nPoint B — Viewing profile:\nSee photo, house, location, next of kin, and payment history.",
        'image'  => '03_tenants_list.png',
    ],
    // Invoices
    [
        'layout' => 'content',
        'title'  => '5.1 Invoices',
        'body'   => "Monthly rent charges sent to tenants.\n\nHow to use:\n1. Go to Financial → Invoices\n2. Click \"New Invoice\"\n3. Select Tenant, Amount, Month/Year, Notes\n4. Click Save\n\nStatuses: Paid (green), Unpaid (red), Partial (yellow)\n\nPoint A — Creating an invoice:\nAppears in tenant's portal. Shows outstanding balance.\n\nPoint B — Exporting Statement:\nClick \"Statement\" to download PDF for the tenant.",
        'image'  => '06_invoices_page.png',
    ],
    // Payments
    [
        'layout' => 'content',
        'title'  => '5.2 Payments',
        'body'   => "Record and track rent payments received.\n\nHow to use:\n1. Go to Financial → Payments\n2. Click \"New Payment\"\n3. Select Invoice, Amount, Method, Receipt Number\n4. Click Save\n\nPoint A — Recording full payment:\nInvoice status → \"Paid\". Dashboard Rent Collected updates.\n\nPoint B — Recording partial payment:\nInvoice status → \"Partial\". Balance shown in reports.\nAdditional payments can be recorded until fully paid.",
        'image'  => '07_payments_page.png',
    ],
    // Expenses
    [
        'layout' => 'content',
        'title'  => '5.3 Expenses',
        'body'   => "Track operational expenses.\n\nHow to use:\n1. Go to Financial → Expenses\n2. Click \"New Expense\"\n3. Enter Description, Amount, Date, Category\n4. Click Save\n\nPoint A — Adding an expense:\nFactored into Company Financials. Reduces Net Profit.\nFor Company tax, expenses (capped at 50%) are deducted.\n\nPoint B — Reviewing over time:\nFilter by date range to identify cost trends and savings.",
        'image'  => '08_expenses_page.png',
    ],
    // Utilities
    [
        'layout' => 'content',
        'title'  => '5.4 Utilities (Water & Garbage)',
        'body'   => "Track water consumption and garbage fees.\n\nHow to use:\n1. Go to Financial → Utilities\n2. Click \"New Utility\"\n3. Select Tenant, Month/Year\n4. Enter Water Start/End Units, Water Rate\n5. Click \"Ok\" to auto-calculate\n6. Set Garbage Fee (default: USh 5,000)\n7. Click Save\n\nFormula:\nTotal = ((End - Start) × Rate) + Garbage Fee\n\nPoint A: Appears in tenant's portal\nPoint B: Use filters to analyze costs",
        'image'  => '09_utilities_page.png',
    ],
    // Financial Reports
    [
        'layout' => 'content',
        'title'  => '5.5 Financial Statements & Reports',
        'body'   => "Detailed financial statements with PDF export.\n\nHow to use:\n1. Go to Financial → Financial Statements & Reports\n2. Filter by Month, Year, Location, Tenant\n3. View: Tenant, Location, House, Expected Rent,\n   Actually Paid, Excess/Balance, Status\n\nPoint A — Monthly report:\nComplete picture of rent collection — who paid, who didn't.\n\nPoint B — Export Tax Report:\nCalculates tax liability and generates PDF for tax authorities.",
        'image'  => '10_financial_reports.png',
    ],
    // Company Financials
    [
        'layout' => 'content',
        'title'  => '5.6 Company Financials & Tax',
        'body'   => "High-level financial overview with tax calculation.\n\nTimeline filters: Monthly, Quarterly, Bi-annually, Yearly, All-time\n\nMetrics: Gross Rent Collected, Total Expenses,\nNet Profit, Taxable Income, Tax Due, Tax Band\n\nUgandan Tax Rules:\n• Individual: 12% above USh 2,820,000 threshold\n• Company: 30% on profit (50% expense cap)\n\nKenyan Tax Rules:\n• Individual: 7.5% MRI on gross rent\n• Company: 30% on profit (50% expense cap)",
        'image'  => '11_company_financials.png',
    ],
    // Company Financials Point A/B
    [
        'layout' => 'section',
        'title'  => 'Company Financials — What Happens When...',
        'body'   => "Point A — Switching to Individual Tax:\nTax calculated using threshold-based formula.\nFor Uganda: 12% on income above USh 2,820,000.\nFor Kenya: 7.5% flat rate on gross rent (MRI).\nNo expense deductions applied.\n\nPoint B — Switching to Company Tax:\n30% tax rate on profit after expense deductions.\nExpenses capped at 50% of gross rent.\nSignificantly different tax liability if you have substantial expenses.\n\nConfigure in: Systems → Company Settings → Tax Resident Status",
        'image'  => null,
    ],
    // Tenant Chat
    [
        'layout' => 'content',
        'title'  => '6. Tenant Chat / Messages',
        'body'   => "Built-in messaging between admin and tenants.\n\n3-Panel Layout:\n• Left: Locations with unread badges\n• Middle: Tenants in selected location\n• Right: Chat conversation thread\n\nFeatures:\n• Real-time audio notifications\n• Read receipts\n• Location-based organization\n• Unread counters\n\nPoint A: Messages appear in tenant's portal Chat\nPoint B: Pop sound on new messages while on chat page",
        'image'  => '12_tenant_chat.png',
    ],
    // Company Settings
    [
        'layout' => 'content',
        'title'  => '7.1 Company Settings',
        'body'   => "Configure company branding and tax preferences.\n\nSettings:\n• Logo — Appears on all PDF documents\n• Favicon — Browser tab icon\n• Company Name, Phone, Email\n• Tax Resident Status (Individual / Company)\n• Currency Symbol (USh, KES, $, £)\n• Address\n\nPoint A — Individual tax:\nUganda: 12% above threshold. Kenya: 7.5% MRI.\n\nPoint B — Company tax:\n30% on profit, expenses capped at 50% of gross.\nLogo appears on all PDFs — receipts, statements, reports.",
        'image'  => '13_general_settings.png',
    ],
    // Audit Logs
    [
        'layout' => 'content',
        'title'  => '7.2 Audit Logs',
        'body'   => "Track all system activity for security.\n\nEvents tracked:\n• Login (green) — Successful login\n• Login Failed (red) — Failed attempt\n• Logout (gray) — User logged out\n• System Crash (red) — Server error (500)\n• Broken Link (yellow) — Page not found (404)\n\nData captured: Timestamp, User, Event, Path,\nStatus Code, IP Address, Error Message\n\nPoint A: Identify unauthorized access attempts\nPoint B: Debug system crashes with error details",
        'image'  => '14_audit_logs.png',
    ],
    // Tenant Portal
    [
        'layout' => 'content',
        'title'  => '8. Tenant Portal',
        'body'   => "Self-service hub for residents.\nURL: /auth/tenant-login\n\nDashboard Stats:\n• Current House — Assigned unit and location\n• Total Balance — Outstanding (red if owed)\n• Total Paid — Lifetime payments (green)\n\nFeatures Available:\n• Latest Invoices table\n• Announcements from management\n• Chat with management\n• Contact information\n• Water/Garbage utility bills\n\nTenants can view but NOT create/edit financial records.",
        'image'  => '15_tenant_portal.png',
    ],
    // Tenant Profile
    [
        'layout' => 'content',
        'title'  => '8.2 Tenant Profile',
        'body'   => "Tenants manage their profile photo.\n\nFeatures:\n• Upload or take a passport-style photo\n• Camera capture on mobile devices\n• Auto-crop to 1:1 aspect ratio\n• Built-in image editor\n• View Next of Kin (read-only)\n\nPoint A — Uploading a photo:\nStored securely, displayed on profile card.\nUsed for admin-generated tenant ID card PDF.\n\nPoint B — Next of Kin:\nRead-only for tenants. Only admin can update\nthrough the Admin Panel's tenant management.",
        'image'  => '16_tenant_profile.png',
    ],
    // PDF Exports
    [
        'layout' => 'section',
        'title'  => '9. PDF Exports & Downloads',
        'body'   => "LUXEHOMES generates professional PDF documents:\n\n• Tenant Statement — Individual invoice & payment details\n• Tax Report — Monthly tax calculation with all tenants\n• Finance Report — Comprehensive financial summary\n• Receipt — Payment receipt with company letterhead\n• Lease Agreement — Formal lease document\n• Tenant ID Card — A6 portrait card with photo\n• General Report — General-purpose template\n\nAll PDFs feature your company logo, name, and contact details as configured in Company Settings.",
        'image'  => null,
    ],
    // FAQ
    [
        'layout' => 'section',
        'title'  => '10. Frequently Asked Questions',
        'body'   => "Q: How to change tax calculation method?\nA: Systems → Company Settings → Tax Resident Status\n\nQ: Can tenants edit their own details?\nA: Only profile photo. Admin manages all other details.\n\nQ: How is rent collection % calculated?\nA: (Rent Collected / Expected Income) × 100\n\nQ: How does water billing calculator work?\nA: Total = ((End - Start) × Rate) + Garbage Fee\n\nQ: What currencies does the system support?\nA: Any symbol in Settings. Tax rules adjust for KES vs others.",
        'image'  => null,
    ],
    // Closing
    [
        'layout' => 'title',
        'title'  => 'Thank You',
        'body'   => "LUXEHOMES — Premium Property Management Suite\n\nFor support, contact:\n+256 763 206 676\n\n© 2026 LUXEHOMES. All rights reserved.",
        'image'  => null,
    ],
];

// ─── Color Palette ────────────────────────────────────────────────────────────
$colorTitle    = '1B1F3B';   // Deep navy
$colorAccent   = 'D4A843';   // Gold
$colorBody     = '333333';   // Dark gray
$colorWhite    = 'FFFFFF';
$colorBg       = 'F5F5F0';   // Light cream
$colorBgDark   = '1B1F3B';   // Dark navy
$colorBgAccent = '2D3561';   // Muted blue

// ─── Helper functions ─────────────────────────────────────────────────────────
function emu($inches) { return (int)($inches * 914400); }

function xmlEscape($str) {
    return htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function getImageSize_safe($path) {
    if (!file_exists($path)) return [1920, 1080];
    $info = @getimagesize($path);
    return $info ? [$info[0], $info[1]] : [1920, 1080];
}

// ─── Build PPTX ──────────────────────────────────────────────────────────────
if (file_exists($outputFile)) unlink($outputFile);

$zip = new ZipArchive();
if ($zip->open($outputFile, ZipArchive::CREATE) !== true) {
    die("Cannot create PPTX file.\n");
}

$totalSlides = count($slides);
$imageRels = [];

// ── [Content_Types].xml ─────────────────────────────────────────────────────
$contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$contentTypes .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
$contentTypes .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
$contentTypes .= '<Default Extension="xml" ContentType="application/xml"/>';
$contentTypes .= '<Default Extension="png" ContentType="image/png"/>';
$contentTypes .= '<Default Extension="jpg" ContentType="image/jpeg"/>';
$contentTypes .= '<Default Extension="jpeg" ContentType="image/jpeg"/>';
$contentTypes .= '<Override PartName="/ppt/presentation.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/>';
for ($i = 1; $i <= $totalSlides; $i++) {
    $contentTypes .= '<Override PartName="/ppt/slides/slide' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>';
}
$contentTypes .= '<Override PartName="/ppt/slideMasters/slideMaster1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideMaster+xml"/>';
$contentTypes .= '<Override PartName="/ppt/slideLayouts/slideLayout1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideLayout+xml"/>';
$contentTypes .= '<Override PartName="/ppt/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>';
$contentTypes .= '</Types>';
$zip->addFromString('[Content_Types].xml', $contentTypes);

// ── _rels/.rels ─────────────────────────────────────────────────────────────
$rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$rootRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
$rootRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="ppt/presentation.xml"/>';
$rootRels .= '</Relationships>';
$zip->addFromString('_rels/.rels', $rootRels);

// ── ppt/presentation.xml ────────────────────────────────────────────────────
$presXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$presXml .= '<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">';
$presXml .= '<p:sldMasterIdLst><p:sldMasterId id="2147483648" r:id="rId1"/></p:sldMasterIdLst>';
$presXml .= '<p:sldIdLst>';
for ($i = 1; $i <= $totalSlides; $i++) {
    $presXml .= '<p:sldId id="' . (255 + $i) . '" r:id="rId' . ($i + 1) . '"/>';
}
$presXml .= '</p:sldIdLst>';
$presXml .= '<p:sldSz cx="12192000" cy="6858000" type="screen16x9"/>';
$presXml .= '<p:notesSz cx="6858000" cy="9144000"/>';
$presXml .= '</p:presentation>';
$zip->addFromString('ppt/presentation.xml', $presXml);

// ── ppt/_rels/presentation.xml.rels ─────────────────────────────────────────
$presRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$presRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
$presRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="slideMasters/slideMaster1.xml"/>';
for ($i = 1; $i <= $totalSlides; $i++) {
    $presRels .= '<Relationship Id="rId' . ($i + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="slides/slide' . $i . '.xml"/>';
}
$presRels .= '<Relationship Id="rId' . ($totalSlides + 2) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>';
$presRels .= '</Relationships>';
$zip->addFromString('ppt/_rels/presentation.xml.rels', $presRels);

// ── Theme ───────────────────────────────────────────────────────────────────
$themeXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$themeXml .= '<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="LUXEHOMES">';
$themeXml .= '<a:themeElements>';
$themeXml .= '<a:clrScheme name="LUXEHOMES">';
$themeXml .= '<a:dk1><a:srgbClr val="1B1F3B"/></a:dk1>';
$themeXml .= '<a:lt1><a:srgbClr val="FFFFFF"/></a:lt1>';
$themeXml .= '<a:dk2><a:srgbClr val="2D3561"/></a:dk2>';
$themeXml .= '<a:lt2><a:srgbClr val="F5F5F0"/></a:lt2>';
$themeXml .= '<a:accent1><a:srgbClr val="D4A843"/></a:accent1>';
$themeXml .= '<a:accent2><a:srgbClr val="4A90D9"/></a:accent2>';
$themeXml .= '<a:accent3><a:srgbClr val="50C878"/></a:accent3>';
$themeXml .= '<a:accent4><a:srgbClr val="E74C3C"/></a:accent4>';
$themeXml .= '<a:accent5><a:srgbClr val="9B59B6"/></a:accent5>';
$themeXml .= '<a:accent6><a:srgbClr val="1ABC9C"/></a:accent6>';
$themeXml .= '<a:hlink><a:srgbClr val="D4A843"/></a:hlink>';
$themeXml .= '<a:folHlink><a:srgbClr val="9B59B6"/></a:folHlink>';
$themeXml .= '</a:clrScheme>';
$themeXml .= '<a:fontScheme name="LUXEHOMES"><a:majorFont><a:latin typeface="Segoe UI Semibold"/><a:ea typeface=""/><a:cs typeface=""/></a:majorFont><a:minorFont><a:latin typeface="Segoe UI"/><a:ea typeface=""/><a:cs typeface=""/></a:minorFont></a:fontScheme>';
$themeXml .= '<a:fmtScheme name="Office"><a:fillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:fillStyleLst><a:lnStyleLst><a:ln w="9525"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="25400"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="38100"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln></a:lnStyleLst><a:effectStyleLst><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle></a:effectStyleLst><a:bgFillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:bgFillStyleLst></a:fmtScheme>';
$themeXml .= '</a:themeElements>';
$themeXml .= '<a:objectDefaults/><a:extraClrSchemeLst/>';
$themeXml .= '</a:theme>';
$zip->addFromString('ppt/theme/theme1.xml', $themeXml);

// ── Slide Master & Layout ───────────────────────────────────────────────────
$slideMaster = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$slideMaster .= '<p:sldMaster xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">';
$slideMaster .= '<p:cSld><p:bg><p:bgPr><a:solidFill><a:srgbClr val="FFFFFF"/></a:solidFill><a:effectLst/></p:bgPr></p:bg><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr/></p:spTree></p:cSld>';
$slideMaster .= '<p:clrMap bg1="lt1" tx1="dk1" bg2="lt2" tx2="dk2" accent1="accent1" accent2="accent2" accent3="accent3" accent4="accent4" accent5="accent5" accent6="accent6" hlink="hlink" folHlink="folHlink"/>';
$slideMaster .= '<p:sldLayoutIdLst><p:sldLayoutId id="2147483649" r:id="rId1"/></p:sldLayoutIdLst>';
$slideMaster .= '</p:sldMaster>';
$zip->addFromString('ppt/slideMasters/slideMaster1.xml', $slideMaster);

$smRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$smRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
$smRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/>';
$smRels .= '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="../theme/theme1.xml"/>';
$smRels .= '</Relationships>';
$zip->addFromString('ppt/slideMasters/_rels/slideMaster1.xml.rels', $smRels);

$slideLayout = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$slideLayout .= '<p:sldLayout xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" type="blank">';
$slideLayout .= '<p:cSld name="Blank"><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr/></p:spTree></p:cSld>';
$slideLayout .= '</p:sldLayout>';
$zip->addFromString('ppt/slideLayouts/slideLayout1.xml', $slideLayout);

$slRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
$slRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
$slRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="../slideMasters/slideMaster1.xml"/>';
$slRels .= '</Relationships>';
$zip->addFromString('ppt/slideLayouts/_rels/slideLayout1.xml.rels', $slRels);

// ─── Build each slide ───────────────────────────────────────────────────────
$imageCounter = 0;

for ($s = 0; $s < $totalSlides; $s++) {
    $slideNum = $s + 1;
    $slide = $slides[$s];
    $layout = $slide['layout'];
    $title  = xmlEscape($slide['title']);
    $body   = $slide['body'];
    $image  = $slide['image'];
    
    $hasImage = ($image && file_exists($imagesDir . '/' . $image));
    $imgRelId = null;
    
    // Slide rels
    $slideRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
    $slideRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
    $slideRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/>';
    
    if ($hasImage) {
        $imageCounter++;
        $imgExt = pathinfo($image, PATHINFO_EXTENSION);
        $imgTarget = 'image' . $imageCounter . '.' . $imgExt;
        $imgRelId = 'rId2';
        $slideRels .= '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/' . $imgTarget . '"/>';
        $zip->addFile($imagesDir . '/' . $image, 'ppt/media/' . $imgTarget);
    }
    
    $slideRels .= '</Relationships>';
    $zip->addFromString('ppt/slides/_rels/slide' . $slideNum . '.xml.rels', $slideRels);
    
    // Build slide XML
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
    $xml .= '<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">';
    $xml .= '<p:cSld>';
    
    // Background
    if ($layout === 'title') {
        // Dark background for title slides
        $xml .= '<p:bg><p:bgPr><a:solidFill><a:srgbClr val="' . $colorBgDark . '"/></a:solidFill><a:effectLst/></p:bgPr></p:bg>';
    } elseif ($layout === 'section') {
        $xml .= '<p:bg><p:bgPr><a:solidFill><a:srgbClr val="' . $colorBgAccent . '"/></a:solidFill><a:effectLst/></p:bgPr></p:bg>';
    } else {
        $xml .= '<p:bg><p:bgPr><a:solidFill><a:srgbClr val="' . $colorBg . '"/></a:solidFill><a:effectLst/></p:bgPr></p:bg>';
    }
    
    $xml .= '<p:spTree>';
    $xml .= '<p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>';
    $xml .= '<p:grpSpPr/>';
    
    // ── Gold accent bar at top ──
    if ($layout !== 'title') {
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="10" name="AccentBar"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="0" y="0"/><a:ext cx="12192000" cy="' . emu(0.06) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
        $xml .= '<a:solidFill><a:srgbClr val="' . $colorAccent . '"/></a:solidFill>';
        $xml .= '<a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '</p:sp>';
    }
    
    // ── Slide number ──
    $xml .= '<p:sp>';
    $xml .= '<p:nvSpPr><p:cNvPr id="11" name="SlideNum"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
    $xml .= '<p:spPr>';
    $xml .= '<a:xfrm><a:off x="' . emu(11.5) . '" y="' . emu(7.1) . '"/><a:ext cx="' . emu(1.0) . '" cy="' . emu(0.3) . '"/></a:xfrm>';
    $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
    $xml .= '</p:spPr>';
    $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="b"/><a:lstStyle/>';
    $xml .= '<a:p><a:pPr algn="r"/><a:r><a:rPr lang="en-US" sz="900" dirty="0"><a:solidFill><a:srgbClr val="' . ($layout === 'title' || $layout === 'section' ? 'AAAAAA' : '999999') . '"/></a:solidFill></a:rPr><a:t>' . $slideNum . ' / ' . $totalSlides . '</a:t></a:r></a:p>';
    $xml .= '</p:txBody></p:sp>';

    // ── TITLE SLIDE ──
    if ($layout === 'title') {
        // Gold decorative line
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="20" name="GoldLine"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(4.0) . '" y="' . emu(2.9) . '"/><a:ext cx="' . emu(5.3) . '" cy="' . emu(0.03) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
        $xml .= '<a:solidFill><a:srgbClr val="' . $colorAccent . '"/></a:solidFill><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr></p:sp>';
        
        // Title
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="2" name="Title"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(1.0) . '" y="' . emu(1.2) . '"/><a:ext cx="' . emu(11.3) . '" cy="' . emu(1.5) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="b"/><a:lstStyle/>';
        $xml .= '<a:p><a:pPr algn="ctr"/><a:r><a:rPr lang="en-US" sz="4800" b="1" dirty="0"><a:solidFill><a:srgbClr val="' . $colorAccent . '"/></a:solidFill><a:latin typeface="Segoe UI Semibold"/></a:rPr><a:t>' . $title . '</a:t></a:r></a:p>';
        $xml .= '</p:txBody></p:sp>';
        
        // Body
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="3" name="Body"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(1.5) . '" y="' . emu(3.2) . '"/><a:ext cx="' . emu(10.3) . '" cy="' . emu(3.0) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="t"/><a:lstStyle/>';
        foreach (explode("\n", $body) as $line) {
            $xml .= '<a:p><a:pPr algn="ctr"/><a:r><a:rPr lang="en-US" sz="1800" dirty="0"><a:solidFill><a:srgbClr val="CCCCCC"/></a:solidFill><a:latin typeface="Segoe UI"/></a:rPr><a:t>' . xmlEscape($line) . '</a:t></a:r></a:p>';
        }
        $xml .= '</p:txBody></p:sp>';
    }
    
    // ── SECTION SLIDE ──
    elseif ($layout === 'section') {
        // Title
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="2" name="Title"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(0.8) . '" y="' . emu(0.3) . '"/><a:ext cx="' . emu(11.5) . '" cy="' . emu(0.9) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="b"/><a:lstStyle/>';
        $xml .= '<a:p><a:pPr algn="l"/><a:r><a:rPr lang="en-US" sz="3200" b="1" dirty="0"><a:solidFill><a:srgbClr val="' . $colorAccent . '"/></a:solidFill><a:latin typeface="Segoe UI Semibold"/></a:rPr><a:t>' . $title . '</a:t></a:r></a:p>';
        $xml .= '</p:txBody></p:sp>';
        
        // Body
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="3" name="Body"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(0.8) . '" y="' . emu(1.4) . '"/><a:ext cx="' . emu(11.5) . '" cy="' . emu(5.3) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="t"/><a:lstStyle/>';
        foreach (explode("\n", $body) as $line) {
            $isBold = (strpos($line, 'Point A') !== false || strpos($line, 'Point B') !== false);
            $sz = $isBold ? '1600' : '1400';
            $clr = $isBold ? $colorAccent : 'E0E0E0';
            $xml .= '<a:p><a:r><a:rPr lang="en-US" sz="' . $sz . '"' . ($isBold ? ' b="1"' : '') . ' dirty="0"><a:solidFill><a:srgbClr val="' . $clr . '"/></a:solidFill><a:latin typeface="Segoe UI"/></a:rPr><a:t>' . xmlEscape($line) . '</a:t></a:r></a:p>';
        }
        $xml .= '</p:txBody></p:sp>';
    }
    
    // ── CONTENT SLIDE (with image) ──
    else {
        // Title
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="2" name="Title"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(0.5) . '" y="' . emu(0.15) . '"/><a:ext cx="' . emu(12.3) . '" cy="' . emu(0.7) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="b"/><a:lstStyle/>';
        $xml .= '<a:p><a:pPr algn="l"/><a:r><a:rPr lang="en-US" sz="2400" b="1" dirty="0"><a:solidFill><a:srgbClr val="' . $colorTitle . '"/></a:solidFill><a:latin typeface="Segoe UI Semibold"/></a:rPr><a:t>' . $title . '</a:t></a:r></a:p>';
        $xml .= '</p:txBody></p:sp>';
        
        if ($hasImage) {
            // Two-column: text left, image right
            // Text column
            $xml .= '<p:sp>';
            $xml .= '<p:nvSpPr><p:cNvPr id="3" name="Body"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
            $xml .= '<p:spPr>';
            $xml .= '<a:xfrm><a:off x="' . emu(0.5) . '" y="' . emu(1.0) . '"/><a:ext cx="' . emu(5.5) . '" cy="' . emu(6.0) . '"/></a:xfrm>';
            $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
            $xml .= '</p:spPr>';
            $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="t"/><a:lstStyle/>';
            foreach (explode("\n", $body) as $line) {
                $isBold = (strpos($line, 'Point A') !== false || strpos($line, 'Point B') !== false || strpos($line, 'How to use') !== false || strpos($line, 'Features') !== false || strpos($line, 'Statuses') !== false || strpos($line, 'Formula') !== false);
                $isHeader = (strpos($line, 'Point A') !== false || strpos($line, 'Point B') !== false);
                $sz = $isHeader ? '1200' : '1100';
                $clr = $isHeader ? $colorAccent : ($isBold ? $colorTitle : $colorBody);
                $xml .= '<a:p><a:r><a:rPr lang="en-US" sz="' . $sz . '"' . ($isBold ? ' b="1"' : '') . ' dirty="0"><a:solidFill><a:srgbClr val="' . $clr . '"/></a:solidFill><a:latin typeface="Segoe UI"/></a:rPr><a:t>' . xmlEscape($line) . '</a:t></a:r></a:p>';
            }
            $xml .= '</p:txBody></p:sp>';
            
            // Image (right side)
            $imgW = emu(6.2);
            $imgH = emu(4.5);
            $imgX = emu(6.3);
            $imgY = emu(1.1);
            
            $xml .= '<p:pic>';
            $xml .= '<p:nvPicPr><p:cNvPr id="4" name="Image"/><p:cNvPicPr><a:picLocks noChangeAspect="1"/></p:cNvPicPr><p:nvPr/></p:nvPicPr>';
            $xml .= '<p:blipFill>';
            $xml .= '<a:blip r:embed="' . $imgRelId . '"/>';
            $xml .= '<a:stretch><a:fillRect/></a:stretch>';
            $xml .= '</p:blipFill>';
            $xml .= '<p:spPr>';
            $xml .= '<a:xfrm><a:off x="' . $imgX . '" y="' . $imgY . '"/><a:ext cx="' . $imgW . '" cy="' . $imgH . '"/></a:xfrm>';
            $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
            // Subtle shadow
            $xml .= '<a:effectLst><a:outerShdw blurRad="76200" dist="38100" dir="5400000" rotWithShape="0"><a:srgbClr val="000000"><a:alpha val="23000"/></a:srgbClr></a:outerShdw></a:effectLst>';
            $xml .= '</p:spPr>';
            $xml .= '</p:pic>';
            
            // Image border/frame
            $xml .= '<p:sp>';
            $xml .= '<p:nvSpPr><p:cNvPr id="5" name="ImgFrame"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
            $xml .= '<p:spPr>';
            $xml .= '<a:xfrm><a:off x="' . $imgX . '" y="' . $imgY . '"/><a:ext cx="' . $imgW . '" cy="' . $imgH . '"/></a:xfrm>';
            $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
            $xml .= '<a:noFill/>';
            $xml .= '<a:ln w="12700"><a:solidFill><a:srgbClr val="' . $colorAccent . '"><a:alpha val="40000"/></a:srgbClr></a:solidFill></a:ln>';
            $xml .= '</p:spPr></p:sp>';
            
        } else {
            // Full-width text
            $xml .= '<p:sp>';
            $xml .= '<p:nvSpPr><p:cNvPr id="3" name="Body"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
            $xml .= '<p:spPr>';
            $xml .= '<a:xfrm><a:off x="' . emu(0.5) . '" y="' . emu(1.0) . '"/><a:ext cx="' . emu(12.3) . '" cy="' . emu(6.0) . '"/></a:xfrm>';
            $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
            $xml .= '</p:spPr>';
            $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="t"/><a:lstStyle/>';
            foreach (explode("\n", $body) as $line) {
                $isBold = (strpos($line, 'Point A') !== false || strpos($line, 'Point B') !== false);
                $sz = $isBold ? '1400' : '1300';
                $clr = $isBold ? $colorAccent : $colorBody;
                $xml .= '<a:p><a:r><a:rPr lang="en-US" sz="' . $sz . '"' . ($isBold ? ' b="1"' : '') . ' dirty="0"><a:solidFill><a:srgbClr val="' . $clr . '"/></a:solidFill><a:latin typeface="Segoe UI"/></a:rPr><a:t>' . xmlEscape($line) . '</a:t></a:r></a:p>';
            }
            $xml .= '</p:txBody></p:sp>';
        }
    }
    
    // ── Footer bar ──
    if ($layout !== 'title') {
        $xml .= '<p:sp>';
        $xml .= '<p:nvSpPr><p:cNvPr id="12" name="Footer"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>';
        $xml .= '<p:spPr>';
        $xml .= '<a:xfrm><a:off x="' . emu(0.5) . '" y="' . emu(7.15) . '"/><a:ext cx="' . emu(6.0) . '" cy="' . emu(0.25) . '"/></a:xfrm>';
        $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln>';
        $xml .= '</p:spPr>';
        $xml .= '<p:txBody><a:bodyPr wrap="square" anchor="b"/><a:lstStyle/>';
        $xml .= '<a:p><a:r><a:rPr lang="en-US" sz="800" dirty="0"><a:solidFill><a:srgbClr val="' . ($layout === 'section' ? 'AAAAAA' : '999999') . '"/></a:solidFill><a:latin typeface="Segoe UI"/></a:rPr><a:t>LUXEHOMES — Premium Property Management Suite</a:t></a:r></a:p>';
        $xml .= '</p:txBody></p:sp>';
    }
    
    $xml .= '</p:spTree>';
    $xml .= '</p:cSld>';
    $xml .= '</p:sld>';
    
    $zip->addFromString('ppt/slides/slide' . $slideNum . '.xml', $xml);
}

$zip->close();

echo "\n✅ PowerPoint generated successfully!\n";
echo "📁 File: " . realpath($outputFile) . "\n";
echo "📊 Total slides: " . $totalSlides . "\n";
echo "🖼️ Images embedded: " . $imageCounter . "\n";
echo "📦 File size: " . number_format(filesize($outputFile) / 1024, 1) . " KB\n";
