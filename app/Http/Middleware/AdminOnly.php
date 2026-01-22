<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('sanctum')->user();

        if (!$admin || !$admin instanceof \App\Models\Admin) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($admin->status !== 'active') {
            return response()->json(['message' => 'Account is not active'], 403);
        }

        return $next($request);
    }
}
