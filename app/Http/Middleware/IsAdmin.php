<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // For now, all authenticated users can access admin routes
        // In production, add a proper role/permission system
        return $next($request);
    }
}
