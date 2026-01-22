<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPortalAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user has an active hotspot session
        if (!session()->has('hotspot_customer')) {
            return redirect()->route('portal.login')
                ->with('warning', 'Your session has expired. Please log in again.');
        }

        // Check if session has expired
        $hotspot = session('hotspot_customer');
        if (now() > $hotspot['expires_at']) {
            session()->forget('hotspot_customer');
            return redirect()->route('portal.login')
                ->with('warning', 'Your session has expired. Please log in again.');
        }

        return $next($request);
    }
}
