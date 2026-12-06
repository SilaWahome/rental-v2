# 🏛️ LUXEHOMES — Premium Property Management Suite

## Complete User Guide & Documentation

> **Version:** 1.0  
> **Last Updated:** July 2026  
> **Support:** +256 763 206 676

---

## Table of Contents

1. [Overview](#1-overview)
2. [Getting Started — Login & Authentication](#2-getting-started--login--authentication)
3. [Admin Dashboard](#3-admin-dashboard)
4. [Property Management Module](#4-property-management-module)
   - 4.1 [Locations](#41-locations)
   - 4.2 [Rental Units (Houses)](#42-rental-units-houses)
   - 4.3 [Tenants](#43-tenants)
5. [Financial Module](#5-financial-module)
   - 5.1 [Invoices](#51-invoices)
   - 5.2 [Payments](#52-payments)
   - 5.3 [Expenses](#53-expenses)
   - 5.4 [Utilities (Water & Garbage)](#54-utilities-water--garbage)
   - 5.5 [Financial Statements & Reports](#55-financial-statements--reports)
   - 5.6 [Company Financials & Tax Reports](#56-company-financials--tax-reports)
6. [Communication Module](#6-communication-module)
   - 6.1 [Tenant Chat / Messages](#61-tenant-chat--messages)
7. [Systems & Administration](#7-systems--administration)
   - 7.1 [Company Settings](#71-company-settings)
   - 7.2 [Audit Logs](#72-audit-logs)
   - 7.3 [AI Assistant](#73-ai-assistant)
8. [Tenant Portal (Resident Self-Service)](#8-tenant-portal-resident-self-service)
   - 8.1 [Tenant Dashboard](#81-tenant-dashboard)
   - 8.2 [My Profile](#82-my-profile)
   - 8.3 [View Invoices & Utilities](#83-view-invoices--utilities)
9. [PDF Exports & Downloads](#9-pdf-exports--downloads)
10. [Frequently Asked Questions](#10-frequently-asked-questions)

---

## 1. Overview

**LUXEHOMES** is a premium, enterprise-grade property management platform designed for estate administrators, landlords, and property managers. It provides specialized tools for managing:

- 🏠 **Properties & Locations** — Track rental units across multiple locations
- 👥 **Tenants** — Full tenant lifecycle management with profiles and ID cards
- 💰 **Finances** — Invoices, payments, expenses, and tax calculations
- 💧 **Utilities** — Water consumption and garbage fee tracking
- 💬 **Communication** — Real-time chat between admin and tenants
- 📊 **Reports** — Financial statements, tax reports, and PDF exports
- 🔒 **Security** — Audit logging, role-based access control

The system has **three main portals**:

| Portal | URL | Purpose |
|--------|-----|---------|
| **Admin Concierge** | `/admin` | Full management dashboard for administrators |
| **Tenant Portal** | `/tenant` | Self-service hub for residents |
| **SaaS Panel** | `/saas` | Super-admin panel for multi-tenant SaaS management |

---

## 2. Getting Started — Login & Authentication

### Admin Login

![Login Page](images/01_login_page.png)

**URL:** `http://your-domain/auth/admin-login`

**Steps to log in:**

1. Navigate to the **Admin Login** page
2. Enter your **email address** (e.g., `admin@luxehomes.com`)
3. Enter your **password** (e.g., `Admin@1234`)
4. Click the **"Sign In"** button
5. You will be redirected to the **Admin Dashboard**

> ⚠️ **Security Note:** After multiple failed login attempts, the system logs the event in the Audit Logs for security review. Change your default password immediately after first login.

### Tenant Login

**URL:** `http://your-domain/auth/tenant-login`

Tenants log in using their registered phone number or email and the password provided by the administrator. The default tenant password is `password123` — tenants should change this immediately.

---

## 3. Admin Dashboard

![Admin Dashboard](images/02_admin_dashboard.png)

The **Admin Dashboard** is the command center of LUXEHOMES. Upon logging in, you are greeted with:

### Greeting Widget
A personalized greeting based on the time of day (Good morning/afternoon/evening), along with special holiday messages on recognized dates (New Year, Christmas, Easter, etc.).

### Statistics Overview Cards

| Stat Card | Description | Color |
|-----------|-------------|-------|
| **Total Houses** | Total number of properties registered in the system | Blue |
| **Vacant Houses** | Properties available for rent (status = vacant) | Green |
| **Registered Hosts** | Total number of signed-up property/airbnb owners | Cyan |
| **Expected Income** | Sum of rent from all currently occupied houses | Amber |
| **Rent Collected** | Actual rent collected for the current month | Green |

### Charts & Visualizations
- **Rent Collection Chart** — Bar chart showing monthly rent collection trends
- **Top Locations Earnings Widget** — Shows which locations generate the most revenue

### What happens when you use the Dashboard:
- **Point A — Monitoring Occupancy:** You can instantly see the ratio of occupied vs. vacant houses. If "Vacant Houses" is high, it signals you need to market those properties or adjust pricing.
- **Point B — Tracking Collections:** Comparing "Expected Income" vs. "Rent Collected" reveals collection efficiency. If collected amount is significantly lower, you need to follow up on unpaid invoices.

---

## 4. Property Management Module

### 4.1 Locations

![Locations Page](images/05_locations_page.png)

Locations represent the **physical areas or estates** where your properties are situated (e.g., "Kampala Central", "Entebbe Gardens").

**How to use:**

1. Navigate to **Property Management → Locations** in the sidebar
2. Click **"New Location"** to add a new estate/area
3. Fill in the location **Name** and **Address**
4. Click **Save**

**What happens when you implement this:**
- **Point A — Adding a Location:** All houses created afterward can be assigned to this location. Financial reports can be filtered by location, making it easy to see which estate is performing best.
- **Point B — Editing/Deleting a Location:** Editing updates the name across all associated houses and reports. Deleting requires that no houses are currently assigned to that location.

---

### 4.2 Rental Units (Houses)

![Rental Units Page](images/04_rentals_management.png)

This module manages individual **rental units/houses** within your locations.

**How to use:**

1. Navigate to **Property Management → Rentals** in the sidebar
2. Click **"New Rental Unit"** to register a new property
3. Fill in the form:
   - **House Number** — Unique identifier (e.g., "A5", "Unit 12")
   - **Location** — Select from available locations
   - **Rent Amount** — Monthly rent in USh
   - **Type** — Property type (apartment, single room, etc.)
   - **Status** — Vacant, Occupied, or Maintenance
4. Click **Save**

**What happens when you implement this:**
- **Point A — Marking a house as "Occupied":** The house appears in the Expected Income calculation on the dashboard. Its rent amount is factored into monthly revenue projections.
- **Point B — Marking a house as "Vacant":** The house is removed from revenue projections and appears in the "Vacant Houses" count on the dashboard, signaling availability for new tenants.

> 💡 **Tip:** Houses marked as "For Sale" are managed in a separate **For Sale** resource and won't appear in the rentals table.

---

### 4.3 Tenants

![Tenants List](images/03_tenants_list.png)

Manage all tenants/residents in the system.

**How to use:**

1. Navigate to **Property Management → Tenants**
2. Click **"New Tenant"** to register a new resident
3. Fill in tenant details:
   - **First Name & Last Name**
   - **Phone Number**
   - **Email** (optional)
   - **ID Number** (National ID)
   - **House Assignment** — Assign to a specific rental unit
   - **Next of Kin details** — Name, phone, ID, and residence
4. Click **Save**

**Features available for each tenant:**
- **View Profile** — See full profile card with photo and details
- **Edit** — Update tenant information
- **Delete** — Remove tenant from system
- **Download ID Card** — Generate a PDF tenant identity card

**What happens when you implement this:**
- **Point A — Assigning a tenant to a house:** The house status automatically reflects that it's occupied. The tenant can now log into the Tenant Portal to view their invoices, pay rent, and communicate with management.
- **Point B — Viewing a tenant profile:** You can see a complete profile card including their photo, assigned house, location, next of kin details, and payment history — useful for ID verification and record keeping.

---

## 5. Financial Module

### 5.1 Invoices

![Invoices Page](images/06_invoices_page.png)

Invoices represent the **monthly rent charges** sent to tenants.

**How to use:**

1. Navigate to **Financial → Invoices**
2. Click **"New Invoice"** to create an invoice
3. Fill in:
   - **Tenant** — Select the tenant
   - **Amount** — The rent amount (auto-populated from house rent)
   - **Month & Year** — Billing period
   - **Notes** — Any additional comments
4. Click **Save**

**Invoice Statuses:**

| Status | Badge Color | Meaning |
|--------|-------------|---------|
| **Paid** | 🟢 Green | Full payment received |
| **Unpaid** | 🔴 Red | No payment received yet |
| **Partial** | 🟡 Yellow | Partial payment made |

**What happens when you implement this:**
- **Point A — Creating an invoice:** The invoice appears in the tenant's portal. They can see their outstanding balance. The "Unpaid" status on the Financial Reports shows which tenants owe money.
- **Point B — Exporting a Statement:** Click the **"Statement"** action on any invoice row to download a PDF statement for that tenant — useful for receipting and record sharing.

---

### 5.2 Payments

![Payments Page](images/07_payments_page.png)

Record and track all **rent payments** received from tenants.

**How to use:**

1. Navigate to **Financial → Payments**
2. Click **"New Payment"** to record a payment
3. Fill in:
   - **Invoice** — Select the invoice being paid
   - **Amount** — Amount received
   - **Payment Method** — Cash, mobile money, bank transfer, etc.
   - **Receipt Number** — External receipt reference
4. Click **Save**

**What happens when you implement this:**
- **Point A — Recording a full payment:** The associated invoice status automatically updates to **"Paid"**. The dashboard's "Rent Collected" stat updates immediately. The payment appears in financial reports.
- **Point B — Recording a partial payment:** The invoice status changes to **"Partial"**. The Financial Reports page shows the exact balance remaining. You can record additional payments against the same invoice until it's fully paid.

> 💡 **Tip:** Each payment can generate a **PDF Receipt** that can be downloaded and shared with the tenant.

---

### 5.3 Expenses

![Expenses Page](images/08_expenses_page.png)

Track all **operational expenses** incurred in property management.

**How to use:**

1. Navigate to **Financial → Expenses**
2. Click **"New Expense"** to record an expense
3. Fill in:
   - **Description** — What the expense was for (e.g., "Plumbing Repair")
   - **Amount** — Cost in USh
   - **Entry Date** — When the expense occurred
   - **Category** — Type of expense
4. Click **Save**

**What happens when you implement this:**
- **Point A — Adding an expense:** The expense is factored into the **Company Financials** page. It reduces the Net Profit and affects tax calculations. For **Company tax type**, expenses (capped at 50% of gross rent) are deducted before calculating taxable income.
- **Point B — Reviewing expenses over time:** Filtering by date range on the Company Financials page lets you compare expenses across months, quarters, or years to identify cost trends and opportunities for savings.

---

### 5.4 Utilities (Water & Garbage)

![Utilities Page](images/09_utilities_page.png)

Track **water consumption and garbage fees** per tenant per month.

**How to use:**

1. Navigate to **Financial → Utilities**
2. Click **"New Utility"** to create a utility bill
3. Fill in:
   - **Tenant** — Select the tenant
   - **Month & Year** — Billing period
   - **Water Start Units** — Meter reading at start of period
   - **Water End Units** — Meter reading at end of period
   - **Water Rate** — Cost per unit of water (USh)
   - **Garbage Fee** — Fixed monthly garbage collection fee (default: USh 5,000)
4. Click the **"Ok"** button to auto-calculate the total
5. Click **Save**

**Auto-Calculation Formula:**
```
Total = ((End Units - Start Units) × Water Rate) + Garbage Fee
```

**What happens when you implement this:**
- **Point A — Recording utility bills:** The utility record appears in the tenant's portal under their Utilities section. They can see their water consumption and garbage charges for each month.
- **Point B — Filtering utilities:** Use the filters above the table (Tenant, Month, Year, Utility Type) to analyze utility costs across different tenants, periods, or utility types.

---

### 5.5 Financial Statements & Reports

![Financial Reports](images/10_financial_reports.png)

Generate detailed **financial statements** with filtering and PDF export capabilities.

**How to use:**

1. Navigate to **Financial → Financial Statements & Reports**
2. Use the filter bar to set:
   - **Month** — Select billing month
   - **Year** — Select year
   - **Location** — Filter by specific estate (or "All Locations")
   - **Tenant** — Filter by specific tenant (or "All Tenants")
3. The table automatically refreshes to show matching invoices

**Table columns:**
- **Tenant** — Tenant name
- **Location** — Estate/area
- **House** — Unit number
- **Expected (Rent)** — The invoiced rent amount
- **Actually Paid** — Total payments received
- **Excess / Balance** — Difference (green = overpaid, red = underpaid)
- **Explanation/Comments** — Invoice notes
- **Status** — Paid/Unpaid/Partial badge

**Available Actions:**
- **📥 Export Tax Report** — Download a comprehensive tax report PDF
- **📄 Statement** — Download individual tenant statement PDF

**What happens when you implement this:**
- **Point A — Generating a monthly report:** You get a complete picture of rent collection for any given month — who paid, who didn't, and how much is outstanding. This is essential for monthly reconciliation.
- **Point B — Exporting a Tax Report:** The system calculates your tax liability based on the configured tax type (Individual or Company) and generates a professional PDF suitable for filing with tax authorities (URA in Uganda, KRA in Kenya).

---

### 5.6 Company Financials & Tax Reports

![Company Financials](images/11_company_financials.png)

A high-level **financial overview** with automatic tax calculation.

**How to use:**

1. Navigate to **Finance → Company Financials**
2. Select a **Timeline** filter:
   - **Monthly** — View finances for a specific month
   - **Quarterly** — Q1, Q2, Q3, or Q4
   - **Bi-annually** — H1 or H2
   - **Yearly** — Full year view
   - **All-time** — Historical total
3. Select the **Year**, and optionally the specific month/quarter/half
4. The financial summary updates automatically

**Financial Metrics Displayed:**

| Metric | Description |
|--------|-------------|
| **Gross Rent Collected** | Total payments received in the period |
| **Total Expenses** | Sum of all recorded expenses |
| **Net Profit** | Gross Rent - Expenses |
| **Taxable Income** | Income subject to tax (varies by tax type) |
| **Tax Due** | Calculated tax amount |
| **Tax Band Applied** | Which tax rule was applied |

**Tax Calculation Rules:**

**For Ugandan Properties (USh):**
- **Individual:** 12% tax on income above USh 2,820,000 threshold
- **Company:** 30% tax on profit (expenses capped at 50% of gross rent)

**For Kenyan Properties (KES):**
- **Individual:** 7.5% Residential Rental Income Tax on gross rent
- **Company:** 30% tax on profit (expenses capped at 50% of gross rent)

**What happens when you implement this:**
- **Point A — Switching from Individual to Company tax:** The tax calculation formula changes entirely. Individual tax has a threshold below which no tax is due, while company tax allows expense deductions but at a higher rate. Configure this in Company Settings.
- **Point B — Exporting PDF:** Click **"Export as PDF"** to generate a professional finance report with all calculations — suitable for accountants, auditors, or investors.

---

## 6. Communication Module

### 6.1 Tenant Chat / Messages

![Tenant Chat](images/12_tenant_chat.png)

A **built-in messaging system** for direct communication between admin and tenants.

**How to use (Admin side):**

1. Navigate to **Tenant Messages** in the sidebar
2. The chat interface has three panels:
   - **Left Panel — Locations:** Shows all locations with tenant counts and unread message badges
   - **Middle Panel — Tenants:** Shows tenants in the selected location with unread indicators
   - **Right Panel — Conversation:** Shows the chat thread with the selected tenant
3. Click a **location** to see its tenants
4. Click a **tenant name** to open their conversation
5. Type your message in the input field at the bottom and click **Send**

**Features:**
- 🔔 **Real-time notifications** — Audio notification when new messages arrive
- ✅ **Read receipts** — Messages are marked as read when viewed
- 📍 **Location-based organization** — Tenants grouped by property location
- 🔢 **Unread counters** — Badge counts showing unread messages per location/tenant

**What happens when you implement this:**
- **Point A — Sending a message to a tenant:** The tenant receives the message in their portal's Chat section. They can reply directly, creating a threaded conversation.
- **Point B — Monitoring unread messages:** The sidebar shows unread counts by location. A pop sound plays when new messages arrive while you're on the chat page, ensuring you never miss urgent tenant communications.

---

## 7. Systems & Administration

### 7.1 Company Settings

![Company Settings](images/13_general_settings.png)

Configure your **company branding and tax preferences**.

**How to use:**

1. Navigate to **Systems → Company Settings**
2. Upload your **Logo** (appears on PDF documents, lease agreements)
3. Upload a **Favicon** (browser tab icon)
4. Fill in company details:
   - **Company Name** — Your business name
   - **Phone** — Contact number
   - **Email** — Company email
   - **Tax Resident Status** — Choose Individual or Company
   - **Currency Symbol** — USh, KES, $, £, etc.
   - **Address** — Physical address
5. Click **"Save Settings"**

**What happens when you implement this:**
- **Point A — Setting Tax Type to "Individual":** All tax calculations across the system (Company Financials, Tax Reports) will use the individual tax formula. For Uganda: 12% above USh 2,820,000 threshold. For Kenya: 7.5% MRI on gross rent.
- **Point B — Setting Tax Type to "Company":** Tax calculations switch to corporate rates — 30% on profit after deducting expenses (capped at 50% of gross rent). This significantly changes your tax liability if you have substantial expenses.

> ⚠️ **Important:** The logo you upload here appears on all generated PDFs — receipts, tenant statements, lease agreements, finance reports, and tax reports.

---

### 7.2 Audit Logs

![Audit Logs](images/14_audit_logs.png)

Track all **system activity** for security and compliance.

**How to use:**

1. Navigate to **Systems → Audit Logs**
2. Use the filters to narrow results:
   - **Event** — Login, Login Failed, Logout, Request Success/Failed, Broken Link, System Crash
   - **User** — Filter by specific user
3. Browse the table showing:
   - **Timestamp** — When the event occurred
   - **User** — Who triggered it
   - **Event** — What happened (color-coded)
   - **Path** — URL path accessed
   - **Status Code** — HTTP response code (200 = success, 404 = not found, 500 = error)
   - **IP Address** — Source IP
   - **Error Message** — Error details if applicable

**Event Color Coding:**

| Event | Color | Meaning |
|-------|-------|---------|
| Login | 🟢 Green | Successful login |
| Login Failed | 🔴 Red | Failed login attempt |
| Logout | ⚪ Gray | User logged out |
| System Crash | 🔴 Red | Server error (500) |
| Broken Link | 🟡 Yellow | Page not found (404) |

**What happens when you implement this:**
- **Point A — Reviewing login attempts:** You can identify unauthorized access attempts by filtering for "Login Failed" events. See which IP addresses are attempting to access the system and take action if suspicious.
- **Point B — Investigating system crashes:** Filter for "System Crash" events to see error messages, stack traces, and the exact path that caused the error — invaluable for debugging and maintaining system stability.

---

### 7.3 AI Assistant

The AI Assistant page provides an integrated **AI-powered chatbot** to help administrators with common tasks, questions, and data analysis. This feature is only available to admin users.

---

## 8. Tenant Portal (Resident Self-Service)

### 8.1 Tenant Dashboard

![Tenant Portal Dashboard](images/15_tenant_portal.png)

The **Tenant Portal** is a self-service hub where residents can view their account information.

**URL:** `http://your-domain/auth/tenant-login`

**Dashboard Statistics:**
- **Current House** — Shows their assigned unit and location
- **Total Balance** — Outstanding amount (red if owed, green if zero)
- **Total Paid** — Lifetime total payments made

**Available Features:**
- 📊 **Latest Invoices Table** — See recent invoices with payment status
- 📢 **Announcements** — View property-wide announcements from management
- 💬 **Chat** — Send messages to management
- 📋 **Contacts** — View property contact information
- 💧 **Water/Garbage Utilities** — View utility bills

---

### 8.2 My Profile

![Tenant Profile](images/16_tenant_profile.png)

Tenants can manage their **profile photo** and view their details.

**How to use:**

1. Navigate to **My Profile** in the tenant sidebar
2. **Upload or take a passport-style photo:**
   - Click the upload zone to select a file
   - Or use camera (on mobile devices) for a live capture
   - The image is automatically cropped to 1:1 aspect ratio
   - Built-in image editor available for adjustments
3. Click **"Update Profile"**

**Sections visible:**
- **Current Profile Card** — Shows current photo at 500×500px
- **Profile Photo Upload** — File upload with drag-and-drop
- **Next of Kin Details (Read-only)** — Shows registered next of kin information

> ⚠️ **Profile Photo Required:** A danger callout appears if no photo is uploaded. Some dashboard features may be restricted until a photo is provided.

**What happens when you implement this:**
- **Point A — Uploading a profile photo:** The photo is stored securely and displayed on the tenant's profile card. It's also used when the admin generates the tenant's ID card PDF.
- **Point B — Viewing Next of Kin:** This section is read-only for tenants. Only the admin can update Next of Kin details through the Admin Panel's tenant management section.

---

### 8.3 View Invoices & Utilities

Tenants can view their:
- **Invoices** — See all monthly rent invoices with payment status
- **Water/Garbage** — View utility bills and consumption history

These views are read-only for tenants. Only admins can create, edit, or delete financial records.

---

## 9. PDF Exports & Downloads

LUXEHOMES generates multiple types of professional PDF documents:

| Document | Generated From | Content |
|----------|---------------|---------|
| **Tenant Statement** | Financial Reports → Statement button | Individual tenant's invoice and payment details |
| **Tax Report** | Financial Reports → Export Tax Report | Monthly tax calculation with all tenant details |
| **Finance Report** | Company Financials → Export as PDF | Comprehensive financial summary with tax bands |
| **Receipt** | Payments → Download Receipt | Payment receipt with company letterhead |
| **Lease Agreement** | Tenant management | Formal lease agreement document |
| **Tenant ID Card** | Tenant profile → Download ID | A6 portrait ID card with photo and details |
| **General Report** | Various | General-purpose report template |

All PDFs feature your company **logo**, **name**, and **contact details** as configured in Company Settings.

---

## 10. Frequently Asked Questions

### Q: How do I change the tax calculation method?
**A:** Go to **Systems → Company Settings** and change the **Tax Resident Status** from "Individual" to "Company" or vice versa. This affects all tax calculations across the system immediately.

### Q: Can tenants edit their own profile details?
**A:** Tenants can only upload/change their profile photo. All other details (name, phone, house assignment, next of kin) are managed by the admin.

### Q: How is the rent collection percentage calculated?
**A:** It's `(Rent Collected / Expected Income) × 100`. Expected Income is the sum of rent from all occupied houses. Rent Collected is the sum of payments for the current month.

### Q: What happens when a tenant moves out?
**A:** The admin should:
1. Update the house status from "Occupied" to "Vacant"
2. Ensure all outstanding invoices are settled
3. Generate a final statement PDF for records
4. Optionally archive or delete the tenant record

### Q: How does the water billing calculator work?
**A:** Enter the meter start and end readings along with the water rate per unit. Click "Ok" to calculate: `Total = ((End - Start) × Rate) + Garbage Fee`. The total is automatically populated.

### Q: Can I filter financial reports by location?
**A:** Yes! The Financial Statements & Reports page has a **Location** filter dropdown. Select any location to see only the invoices for tenants in that area.

### Q: How do I know if I have unread tenant messages?
**A:** The Tenant Chat page shows:
- 🔴 Unread badge counts next to each location
- 🔊 Audio notification sound when new messages arrive
- The sidebar badge counter updates in real-time

### Q: What currencies does the system support?
**A:** You can set any currency symbol in Company Settings (e.g., USh, KES, $, £, €). The system automatically adjusts tax calculations based on whether you're using KES (Kenyan Shillings) or other currencies (defaulting to Ugandan tax rules).

---

> 📞 **Need more help?** Contact LUXEHOMES support at **+256 763 206 676**
