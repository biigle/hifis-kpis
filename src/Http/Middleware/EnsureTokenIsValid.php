<?php

namespace Biigle\Modules\HifisKpis\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTokenIsValid
{
    public function handle(Request $request, Closure $next)
    {
        $expected = config('hifis_kpis.token');
        $token = $request->bearerToken();

        // An unset token must never grant access.
        if (empty($expected) || !is_string($token) || !hash_equals($expected, $token)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
