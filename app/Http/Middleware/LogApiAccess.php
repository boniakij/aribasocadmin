<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $response = $next($request);
        $duration = round((microtime(true) - $start) * 1000, 2);

        // Basic logging to DB or File
        // For high volume, DB might be heavy, but requested for "API Access Log" view
        if (!app()->runningInConsole()) {
            try {
                \Illuminate\Support\Facades\DB::table('api_logs')->insert([
                    'user_id' => $request->user()?->id,
                    'method' => $request->method(),
                    'endpoint' => $request->path(),
                    'ip_address' => $request->ip(),
                    'status_code' => $response->getStatusCode(),
                    'duration_ms' => $duration,
                    'created_at' => now(),
                    'user_agent' => $request->userAgent(),
                ]);
            } catch (\Exception $e) {
                // Fail silently to not impact API performance
            }
        }

        return $response;
    }
}
