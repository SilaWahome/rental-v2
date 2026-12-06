<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Filament\Facades\Filament;
use Symfony\Component\HttpFoundation\Response;

class LogTenantActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log if authenticated as a tenant/user
        if (Auth::check()) {
            $statusCode = $response->getStatusCode();
            $method = $request->method();

            // Log conditions:
            // 1. All non-GET requests (Writes/Actions)
            // 2. Any failed request (4xx or 5xx)
            if ($method !== 'GET' || $statusCode >= 400) {
                $event = $statusCode >= 400 ? 'request_failed' : 'request_success';
                
                // Don't log passwords or sensitive fields
                $payload = $request->except(['password', 'password_confirmation', 'current_password', '_token']);

                AuditLog::create([
                    'tenant_id' => null,
                    'user_id' => Auth::id(),
                    'event' => $event,
                    'path' => $request->path(),
                    'method' => $method,
                    'status_code' => $statusCode,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'payload' => !empty($payload) ? $payload : null,
                    'error_message' => $statusCode >= 400 ? $this->getErrorMessage($response) : null,
                ]);
            }
        }

        return $response;
    }

    protected function getErrorMessage(Response $response): ?string
    {
        // Try to extract error message from response if possible
        if (method_exists($response, 'getContent')) {
            $content = json_decode($response->getContent(), true);
            return $content['message'] ?? $content['error'] ?? substr($response->getContent(), 0, 255);
        }
        return null;
    }
}
