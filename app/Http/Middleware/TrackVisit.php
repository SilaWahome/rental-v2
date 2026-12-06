<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only log GET requests that are not AJAX, not bots, and are for the landing page
        $ua = strtolower((string) $request->header('User-Agent', ''));
        $isBot = $ua === '' || preg_match('/bot|crawl|spider|slurp|curl|wget|python/i', $ua) === 1;

        if ($request->isMethod('get') && !$request->ajax() && !$isBot && $request->is('/')) {
            \App\Models\Visit::create([
                'tenant_id' => null,
                'ip_address' => $this->maskIp($request->ip()),
                'user_agent' => substr((string) $request->header('User-Agent'), 0, 255),
            ]);
        }

        return $next($request);
    }

    /**
     * Mask sensitive parts of the IP address.
     * IPv4: 192.168.1.1 -> 192.xxx.xxx.1
     * IPv6: 2001:0db8:85a3:0000:0000:8a2e:0370:7334 -> 2001:xxxx:xxxx:xxxx:xxxx:xxxx:xxxx:7334
     */
    protected function maskIp(?string $ip): string
    {
        if (!$ip) {
            return '0.0.0.0';
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            if (count($parts) === 4) {
                return $parts[0] . '.xxx.xxx.' . $parts[3];
            }
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = explode(':', $ip);
            if (count($parts) >= 2) {
                $last = end($parts);
                return $parts[0] . ':xxxx:xxxx:xxxx:xxxx:xxxx:xxxx:' . $last;
            }
        }

        return 'xxx.xxx.xxx.xxx';
    }
}
