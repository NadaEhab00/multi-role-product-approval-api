<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    public function handle($request, Closure $next)
{
    if ($request->user() && $request->user()->isVendor()) {
        return $next($request);
    }
    return response()->json(['error' => 'Unauthorized'], 403);
}

}
