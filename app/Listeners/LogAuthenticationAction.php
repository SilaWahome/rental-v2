<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Request;

class LogAuthenticationAction
{
    protected \App\Services\TelegramService $telegramService;

    public function __construct(\App\Services\TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    public function handle($event): void
    {
        $ip = Request::ip();
        $userAgent = Request::userAgent();

        if ($event instanceof Login) {
            AuditLog::create([
                'user_id' => $event->user->id,
                'event' => 'login',
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'path' => Request::path(),
                'method' => Request::method(),
                'status_code' => 200,
            ]);

            // Notify Telegram
            $email = $event->user->email ?? 'Unknown User';
            $name = $event->user->name ?? 'User';
            $this->telegramService->sendMessage(
                "🔑 <b>User Login Alert</b>\n" .
                "<b>User:</b> {$name} ({$email})\n" .
                "<b>IP Address:</b> {$ip}\n" .
                "<b>Time:</b> " . now()->toDateTimeString()
            );
        } elseif ($event instanceof Failed) {
            AuditLog::create([
                'user_id' => $event->user ? $event->user->id : null,
                'event' => 'login_failed',
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'path' => Request::path(),
                'method' => Request::method(),
                'status_code' => 401,
                'payload' => ['email' => $event->credentials['email'] ?? 'unknown'],
                'error_message' => 'Invalid credentials or failed authentication attempt.',
            ]);

            // Notify Telegram of failed login attempt
            $email = $event->credentials['email'] ?? 'unknown';
            $this->telegramService->sendMessage(
                "⚠️ <b>Failed Login Attempt</b>\n" .
                "<b>Email Attempted:</b> {$email}\n" .
                "<b>IP Address:</b> {$ip}\n" .
                "<b>Time:</b> " . now()->toDateTimeString()
            );
        } elseif ($event instanceof Logout) {
            AuditLog::create([
                'user_id' => $event->user ? $event->user->id : null,
                'event' => 'logout',
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'path' => Request::path(),
                'method' => Request::method(),
                'status_code' => 200,
            ]);
        }
    }
}
