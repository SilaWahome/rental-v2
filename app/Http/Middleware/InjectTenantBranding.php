<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Colors\Color;

class InjectTenantBranding
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $client = \App\Models\Client::first();
        
        if ($client && !empty($client->primary_color)) {
            try {
                FilamentColor::register([
                    'primary' => Color::hex($client->primary_color),
                ]);
            } catch (\Exception $e) {
                // Fallback to orange if hex is invalid
                FilamentColor::register([
                    'primary' => Color::Orange,
                ]);
            }
        }

        return $next($request);
    }
}
