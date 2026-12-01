<?php

namespace App\Http\Middleware;

use App\Models\IpBlock;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IpFilter
{
    public function handle(Request $request, Closure $next)
    {
        $clientIp = $request->getClientIp();
        $blockedIps = Cache::remember('ip_blocks_map', 300, function () {
            return IpBlock::pluck('reason', 'ip_no')->all();
        });

        if (isset($blockedIps[$clientIp])) {
            abort(403, 'You are restricted to access the site. Reason: ' . $blockedIps[$clientIp]);
        }

        return $next($request);
    }
}
