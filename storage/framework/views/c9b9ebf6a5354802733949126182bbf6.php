<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LUXEHOMES Technical Documentation</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
            @bottom-right {
                content: counter(page);
                font-family: 'Outfit', sans-serif;
                font-size: 9px;
                color: #94a3b8;
            }
        }
        
        body {
            font-family: 'Outfit', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            line-height: 1.5;
            font-size: 11px;
            background-color: #ffffff;
        }

        h1, h2, h3, h4 {
            color: #0f172a;
            font-weight: 700;
            margin-top: 0;
        }

        h1 {
            font-size: 24px;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 16px;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-top: 30px;
            margin-bottom: 15px;
            page-break-after: avoid;
        }

        h3 {
            font-size: 13px;
            color: #475569;
            margin-top: 20px;
            margin-bottom: 8px;
            page-break-after: avoid;
        }

        p {
            margin-bottom: 12px;
            text-align: justify;
        }

        /* Cover Page */
        .cover {
            page-break-after: always;
            height: 100%;
            padding-top: 60px;
            position: relative;
        }

        .cover-header {
            border-left: 4px solid #d4af37;
            padding-left: 20px;
            margin-bottom: 80px;
        }

        .cover-title {
            font-size: 36px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .cover-subtitle {
            font-size: 16px;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .cover-body {
            margin-bottom: 120px;
        }

        .cover-desc {
            font-size: 12px;
            color: #475569;
            max-width: 80%;
            line-height: 1.6;
        }

        .cover-footer {
            position: absolute;
            bottom: 40px;
            left: 0;
            border-top: 1px solid #e2e8f0;
            width: 100%;
            padding-top: 20px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 4px 0;
            font-size: 10px;
            color: #64748b;
        }

        .meta-table td.label {
            font-weight: 600;
            color: #475569;
            width: 120px;
        }

        /* General Tables */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            page-break-inside: avoid;
        }

        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
            vertical-align: middle;
        }

        table.data-table th {
            background-color: #f8fafc;
            color: #0f172a;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table.data-table td {
            font-size: 10px;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Code Block Styling */
        code {
            font-family: Consolas, Monaco, 'Courier New', monospace;
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 2px 4px;
            border-radius: 4px;
            font-size: 9.5px;
        }

        pre {
            background-color: #0f172a;
            color: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            overflow-x: auto;
            margin: 15px 0;
            page-break-inside: avoid;
        }

        pre code {
            background-color: transparent;
            color: inherit;
            padding: 0;
            font-size: 9px;
            line-height: 1.4;
        }

        /* Flowcharts / Visual Diagrams in PDF */
        .diagram-container {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            page-break-inside: avoid;
        }

        .diagram-title {
            font-size: 10px;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 10px;
            text-align: center;
        }

        .flow-node {
            border: 1.5px solid #cbd5e1;
            background-color: #ffffff;
            border-radius: 6px;
            padding: 10px;
            margin: 5px auto;
            width: 80%;
            text-align: center;
            font-weight: 600;
            font-size: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .flow-arrow {
            text-align: center;
            font-size: 14px;
            color: #d4af37;
            margin: 2px 0;
            font-weight: bold;
        }

        .flow-node.active {
            border-color: #d4af37;
            background-color: #fffbeb;
            color: #b45309;
        }

        /* Highlights & Alerts */
        .highlight-box {
            border-left: 3px solid #d4af37;
            background-color: #fdfaf2;
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 0 6px 6px 0;
            page-break-inside: avoid;
        }

        .highlight-box p {
            margin: 0;
            font-size: 10.5px;
            color: #475569;
        }

        .page-break {
            page-break-before: always;
        }

        ul, ol {
            margin-bottom: 12px;
            padding-left: 20px;
        }

        li {
            margin-bottom: 4px;
            font-size: 11px;
        }

        .badge {
            background-color: #e2e8f0;
            color: #475569;
            padding: 2px 6px;
            border-radius: 9999px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge.success {
            background-color: #dcfce7;
            color: #15803d;
        }
    </style>
</head>
<body>

    <!-- Cover Page -->
    <div class="cover">
        <div class="cover-header">
            <div class="cover-title">LUXEHOMES</div>
            <div class="cover-subtitle">Technical Documentation & System Specification</div>
        </div>
        
        <div class="cover-body">
            <p class="cover-desc">
                This document serves as the comprehensive technical guide and architectural specification for LUXEHOMES. It outlines the multi-portal system design, subdirectory-aware authentication mechanisms, progressive web application settings, integrations (DeepSeek AI & Telegram bot webhook), and the core database schema definition.
            </p>
        </div>
        
        <div class="cover-footer">
            <table class="meta-table">
                <tr>
                    <td class="label">System Version:</td>
                    <td>Laravel 12.0 / Filament 5.3</td>
                    <td class="label">Date Generated:</td>
                    <td><?php echo e(date('d M Y')); ?></td>
                </tr>
                <tr>
                    <td class="label">Target Platform:</td>
                    <td>WAMP / Apache Web Stack</td>
                    <td class="label">Status:</td>
                    <td><span class="badge success">Active</span></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Table of Contents Placeholder (Standard layout style) -->
    <h2>1. System Architecture & Portal Design</h2>
    <p>
        LUXEHOMES is structured as an ecosystem containing three separate web portals designed to serve specific business requirements:
    </p>

    <div class="diagram-container">
        <div class="diagram-title">System Portals & Database Flow</div>
        <div class="flow-node active">SaaS Management Portal (/saas)<br><span style="font-weight: normal; font-size: 9px; color: #475569;">Superadmin Control & Client Branding Settings</span></div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node">Central Database (rental_house)<br><span style="font-weight: normal; font-size: 9px; color: #475569;">Central Repository for all Entities</span></div>
        <div class="flow-arrow">↑</div>
        <div class="flow-node active">Property Admin Portal (/admin)<br><span style="font-weight: normal; font-size: 9px; color: #475569;">Staff operations, leases, expenses, billing</span></div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node">Resident Tenant Portal (/tenant)<br><span style="font-weight: normal; font-size: 9px; color: #475569;">Self-service billing, announcements, utilities</span></div>
    </div>

    <h3>1.1 SaaS Portal (/saas)</h3>
    <p>
        Provides central management controls. Superadmins handle the registration of Clients (Organizations) and manage administrative user accounts. Branding configuration rules (primary colors, logotypes, and favicons) are stored here to configure properties on the customer-facing portals.
    </p>

    <h3>1.2 Central Admin Portal (/admin)</h3>
    <p>
        Serves property managers and staff administrators. It offers resource tools for overseeing regional property lists (Locations), unit lists (Houses and Airbnb properties), utility consumption logs (Water and Garbage bills), financial ledgers (Invoices, Payments, Expenses), SMS dispatch templates, and broadcast newsletters.
    </p>

    <h3>1.3 Tenant Portal (/tenant)</h3>
    <p>
        A resident-only panel allowing renters to track rental agreements, view their current monthly utility reading and overall invoicing history, submit support tickets directly, and stay up to date via announcement feeds.
    </p>

    <div class="page-break"></div>

    <h2>2. Subdirectory-Aware Custom Authentication Flow</h2>
    <p>
        To prevent Livewire absolute URL mapping failures when the application is hosted in deep server folders under Apache (e.g. WAMP directory subpaths), LUXEHOMES uses a fully standardized HTML POST login workflow:
    </p>

    <div class="diagram-container">
        <div class="diagram-title">Authentication Pipeline</div>
        <div class="flow-node">Browser accesses Panel URL (/admin)</div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node active">FilamentRedirectToLogin Middleware intercepts Request</div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node">Browser is redirected to HTML Form (/auth/admin-login)</div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node active">POST Submit to AuthController@login</div>
        <div class="flow-arrow">↓</div>
        <div class="flow-node">Session Regenerates and redirects to Dashboard</div>
    </div>

    <h3>2.1 Middleware Specifications</h3>
    <ul>
        <li><strong>FilamentRedirectToLogin</strong>: Bypasses standard Filament authentication routes. Resolves the specific target panel and sends the client to the plain HTML login layout.</li>
        <li><strong>CheckIfSuspended</strong>: Prevents suspended users (user record <code>is_suspended = 1</code>) from accessing properties and features, locking them to a read-only dashboard dashboard alert.</li>
    </ul>

    <h2>3. PWA & Service Worker Configuration</h2>
    <p>
        LUXEHOMES incorporates offline PWA support. The service worker scope and path mappings are configured dynamically to prevent subdirectory mismatch bugs:
    </p>
    <div class="highlight-box">
        <p>
            <strong>Service Worker Registration</strong>: Dynamic scripts load the worker path relative to the active site url (<code>asset("sw.js")</code>) and map the scope to the base URL folder (<code>asset("/")</code>).
        </p>
    </div>

    <h3>3.1 Caching Guidelines</h3>
    <ul>
        <li><strong>Pre-caching</strong>: Critical HTML pages (like <code>offline.html</code>) are saved on service worker activation.</li>
        <li><strong>Static Assets Cache-First</strong>: CSS, Javascript files, and layout images are stored locally to bypass subsequent network requests.</li>
        <li><strong>Dynamic Network-First</strong>: Navigation queries are checked online and fall back to the pre-cached offline interface only when connection drops.</li>
    </ul>

    <div class="page-break"></div>

    <h2>4. Business Logic & Integrations</h2>

    <h3>4.1 DeepSeek AI Assistant</h3>
    <p>
        The AI interface (<code>DeepSeekService.php</code>) links live system metadata to the language model and processes local database updates:
    </p>
    <ul>
        <li><strong>AI System Context</strong>: Automatically compiles statistical ratios (occupancy numbers, empty houses, collected funds, and unpaid arrears) into the chat system prompt.</li>
        <li><strong>Automated NLP Commands</strong>:
            <ul>
                <li>Create tenant workflow: Automatically links a user to a vacant unit, registers their profile, and updates the house status.</li>
                <li>SMS dispatch commands: Initiates client message notifications directly from conversational prompts.</li>
            </ul>
        </li>
    </ul>

    <h3>4.2 Telegram Webhook Bot Integration</h3>
    <p>
        Residents can easily sync their profiles using their Telegram app by accessing their tenant UUID.
    </p>
    <ul>
        <li><strong>Linking Workflow</strong>: Webhook maps <code>/start {uuid}</code> messages, mapping the chat ID for future reminders.</li>
        <li><strong>Receipt Processing</strong>: Residents upload a photo of payment checks/receipts. The webhook fetches the file, stores it locally, and creates a <code>PaymentReceipt</code> record for administrative audit.</li>
    </ul>

    <h2>5. Database Schema & Data Models</h2>
    <p>
        Below is the table layout mapping the primary database models:
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25%;">Table Name</th>
                <th style="width: 45%;">Description</th>
                <th style="width: 30%;">Primary Keys & Scopes</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>users</code></td>
                <td>Stores staff login credentials, roles (Admin/Staff), and status.</td>
                <td><code>id</code>, <code>role</code>, <code>is_suspended</code></td>
            </tr>
            <tr>
                <td><code>clients</code></td>
                <td>SaaS client organization records and panel branding options.</td>
                <td><code>id</code> (String), <code>primary_color</code></td>
            </tr>
            <tr>
                <td><code>tenants</code></td>
                <td>Detailed record of renter residents linked to specific houses.</td>
                <td><code>id</code>, <code>house_id</code>, <code>telegram_chat_id</code></td>
            </tr>
            <tr>
                <td><code>houses</code></td>
                <td>Rental properties, unit statistics, price, and selling options.</td>
                <td><code>id</code>, <code>location_id</code>, <code>is_selling</code></td>
            </tr>
            <tr>
                <td><code>invoices</code></td>
                <td>Monthly renter billings.</td>
                <td><code>id</code>, <code>tenant_id</code>, <code>status</code></td>
            </tr>
            <tr>
                <td><code>payments</code></td>
                <td>Payment transactions linked to invoices.</td>
                <td><code>id</code>, <code>invoice_id</code></td>
            </tr>
            <tr>
                <td><code>expenses</code></td>
                <td>Property upkeep expenses.</td>
                <td><code>id</code>, <code>category</code></td>
            </tr>
            <tr>
                <td><code>water_garbages</code></td>
                <td>Utility consumption metrics.</td>
                <td><code>id</code>, <code>tenant_id</code></td>
            </tr>
            <tr>
                <td><code>audit_logs</code></td>
                <td>System action and access logs.</td>
                <td><code>id</code>, <code>user_id</code></td>
            </tr>
        </tbody>
    </table>

</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/docs/technical-documentation.blade.php ENDPATH**/ ?>