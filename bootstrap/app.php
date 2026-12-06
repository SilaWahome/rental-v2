<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\TrackVisit::class);
        $middleware->validateCsrfTokens(except: [
            'pesapal/ipn',
            'paystack/webhook',
        ]);
    })
    ->withExceptions(function (\Illuminate\Foundation\Configuration\Exceptions $exceptions): void {
        $exceptions->reportable(function (\Throwable $e) {
            $request = request();
            $statusCode = 500;
            $event = 'system_crash';

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                $statusCode = 404;
                $event = 'broken_link';
            } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                $statusCode = $e->getStatusCode();
                $event = 'request_failed';
            }

            // Only log if it's a real error or broken link
            // We can skip some noise if needed, but the user specifically asked for these.
            
            // Prevent infinite recursion if the database is down
            try {
                \App\Models\AuditLog::create([
                    'tenant_id' => null,
                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
                    'event' => $event,
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'status_code' => $statusCode,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'error_message' => $e->getMessage() ?: get_class($e),
                    'payload' => $request->except(['password', 'password_confirmation', '_token']),
                ]);
            } catch (\Throwable $auditError) {
                // If logging to DB fails, we just let it go to the standard Laravel log
                // to avoid infinite recursion.
                \Illuminate\Support\Facades\Log::error('Audit log failed: ' . $auditError->getMessage());
            }

            // Send Telegram Notification on system crash
            if ($statusCode === 500) {
                try {
                    $telegram = app(\App\Services\TelegramService::class);
                    $errMsg = $e->getMessage() ?: get_class($e);
                    $file = $e->getFile();
                    $line = $e->getLine();
                    $telegram->sendMessage(
                        "💥 <b>System Crash Alert</b>\n" .
                        "<b>Error:</b> {$errMsg}\n" .
                        "<b>File:</b> {$file}:{$line}\n" .
                        "<b>Path:</b> {$request->method()} /{$request->path()}\n" .
                        "<b>Time:</b> " . now()->toDateTimeString()
                    );
                } catch (\Throwable $telegramError) {
                    \Illuminate\Support\Facades\Log::error('Telegram notification on crash failed: ' . $telegramError->getMessage());
                }
            }
        });
    })->create();
