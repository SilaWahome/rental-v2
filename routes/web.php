<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesapalController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\IotechController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ImpersonationController;

// ── Frontend Routes ──────────────────────────────────────────────────────────
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog.index');
Route::get('/blog/{post}', [FrontendController::class, 'showPost'])->name('blog.show');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');
Route::post('/subscribe', [FrontendController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::get('/demo', function() { return view('frontend.demo'); })->name('demo');
Route::post('/demo/login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::get('/location-financial-report', [FrontendController::class, 'locationFinancialReport'])->name('location.financial.report');

// ── Custom Auth Routes (plain HTML — no Livewire) ───────────────────────────
// These bypass the Livewire AJAX subdirectory URL mismatch under Apache/WAMP.
Route::get('/auth/admin-login',   [AuthController::class, 'showAdminLogin'])->name('auth.admin.login');
Route::get('/auth/saas-login',    [AuthController::class, 'showSaasLogin'])->name('auth.saas.login');
Route::get('/auth/tenant-login',  [AuthController::class, 'showTenantLogin'])->name('auth.tenant.login');
Route::post('/auth/login',        [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/tenant-login', [AuthController::class, 'tenantLogin'])->name('auth.tenant.login.post');
Route::post('/auth/logout',       [AuthController::class, 'logout'])->name('auth.logout');

// ── Tenant Link Redirect ─────────────────────────────────────────────────────
Route::get('/t/{tenant}', function (\App\Models\Tenant $tenant) {
    return redirect()->route('auth.admin.login');
})->name('tenant.link');

// ── API Stats ────────────────────────────────────────────────────────────────
Route::get('/api/stats', function () {
    $today  = \App\Models\Visit::whereDate('created_at', \Illuminate\Support\Carbon::today())->count();
    $active = \App\Models\Visit::where('created_at', '>=', \Illuminate\Support\Carbon::now()->subMinutes(5))->distinct('ip_address')->count();
    return response()->json(['today' => $today, 'active' => $active, 'time' => now()->format('H:i:s')]);
});

// ── Tenant ID Card Download ──────────────────────────────────────────────────
Route::get('/tenant/{tenant}/download-id', function (\App\Models\Tenant $tenant) {
    $webUser = \Illuminate\Support\Facades\Auth::guard('web')->user();
    $tenantUser = \Illuminate\Support\Facades\Auth::guard('tenant')->user();

    $isAuthorizedAdmin = $webUser && ($webUser->isSuperAdmin() || $webUser->isAdmin() || $webUser->isStaff());
    $isOwningTenant = $tenantUser && $tenantUser->id === $tenant->id;

    if (!$isAuthorizedAdmin && !$isOwningTenant) {
        abort(403, 'Unauthorized access.');
    }

    $settings = \App\Models\Setting::first();
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.tenant-card', ['tenant' => $tenant, 'settings' => $settings]);
    $pdf->setPaper('a6', 'portrait');
    return $pdf->download("LUXEHOMES_ID_{$tenant->first_name}_{$tenant->last_name}.pdf");
})->name('tenant.download-id');

// ── PesaPal Routes ───────────────────────────────────────────────────────────
Route::post('/invoices/{invoice}/pay-pesapal', [PesapalController::class, 'initiatePayment'])->name('pesapal.pay');
Route::get('/pesapal/callback', [PesapalController::class, 'callback'])->name('pesapal.callback');
Route::get('/pesapal/ipn', [PesapalController::class, 'ipn'])->name('pesapal.ipn');

// ── Paystack Routes ──────────────────────────────────────────────────────────
Route::post('/invoices/{invoice}/pay-paystack', [PaystackController::class, 'initiatePayment'])->name('paystack.pay');
Route::get('/paystack/callback', [PaystackController::class, 'callback'])->name('paystack.callback');
Route::post('/paystack/webhook', [PaystackController::class, 'webhook'])->name('paystack.webhook');

// ── ioTec Pay Routes ─────────────────────────────────────────────────────────
Route::post('/invoices/{invoice}/pay-iotech', [IotechController::class, 'initiatePayment'])->name('iotech.pay');
Route::post('/admin/invoices/{invoice}/prompt-iotech', [IotechController::class, 'promptTenantPayment'])->name('iotech.prompt');
Route::get('/iotech/callback', [IotechController::class, 'callback'])->name('iotech.callback');
Route::post('/iotech/webhook', [IotechController::class, 'webhook'])->name('iotech.webhook');

// ── Airbnb & Hotel Booking Route ─────────────────────────────────────────────
Route::post('/houses/{house}/book', [BookingController::class, 'store'])->name('bookings.store');

// ── SaaS Impersonation Routes ────────────────────────────────────────────────
Route::get('/saas/impersonate/client/{client}', [ImpersonationController::class, 'impersonateClient'])->name('saas.impersonate.client');
Route::get('/saas/impersonate/user/{user}', [ImpersonationController::class, 'impersonateUser'])->name('saas.impersonate.user');
Route::get('/saas/stop-impersonating', [ImpersonationController::class, 'stop'])->name('saas.stop-impersonating');
