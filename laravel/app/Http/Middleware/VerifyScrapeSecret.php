<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyScrapeSecret
{
    public function handle(Request $request, Closure $next)
    {
        $secret = env('SCRAPE_SECRET');
        $header = $request->header('X-Scrape-Secret');

        if (!$secret || !hash_equals($secret, (string) $header)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}