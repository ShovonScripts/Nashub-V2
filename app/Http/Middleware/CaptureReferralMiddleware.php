<?php

namespace App\Http\Middleware;

use App\Services\ReferralService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureReferralMiddleware
{
    public function __construct(private ReferralService $referralService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $code = trim((string) $request->query('ref'));

        $response = $next($request);

        if ($code === '' || !$this->referralService->enabled() || !$this->referralService->referrerForCode($code)) {
            return $response;
        }

        $name = $this->referralService->cookieName();
        $days = (int) config('referral.cookie.lifetime_days', 30);

        return $response->withCookie(cookie($name, $code, $days * 1440, null, null, false, true));
    }
}
