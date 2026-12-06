<?php

namespace App\Observers;

use App\Models\Tenant;
use App\Models\SmsTemplate;
use App\Services\SmsService;

class TenantObserver
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Handle the Tenant "created" event.
     */
    public function created(Tenant $tenant): void
    {
        $template = SmsTemplate::where('title', 'Welcome Message')->first();

        $content = $template ? $template->content : "Hello {tenant_name}, welcome to {website_name}! You can access your tenant portal at: " . url('/tenant') . " . Use your email and the password provided to log in.";

        $this->smsService->sendSms($tenant, $content);
    }

    /**
     * Handle the Tenant "updated" event.
     */
    public function updated(Tenant $tenant): void
    {
        //
    }

    /**
     * Handle the Tenant "deleted" event.
     */
    public function deleted(Tenant $tenant): void
    {
        //
    }
}
