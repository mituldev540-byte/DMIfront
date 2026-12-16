<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestrictIp
{
    public function handle(Request $request, Closure $next)
    {
        $allowedIps = DB::table('allowed_ips')
            ->where('status', 1)
            ->pluck('ip_address')
            ->toArray();

        if (!in_array($request->ip(), $allowedIps)) {
            abort(403, 'Access denied. Your IP is not authorized');
        }

        return $next($request);
    }
}