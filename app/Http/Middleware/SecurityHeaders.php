<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));

        View::share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $appUrl = config('app.url');
        $isLocal = $appUrl && (str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1'));

        $appHost = $appUrl;
        $devServer = $isLocal
            ? 'http://localhost:5173 http://127.0.0.1:5173'
            : '';

        $connectSrc = $isLocal
            ? "connect-src 'self' $appHost http://localhost:8000 $devServer ws://localhost:5173 ws://127.0.0.1:5173"
            : "connect-src 'self'";

        $scriptSrc = $isLocal
            ? "script-src 'self' $appHost $devServer 'unsafe-inline' 'unsafe-eval'"
            : "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'";

        $styleSrc = $isLocal
            ? "style-src 'self' 'unsafe-inline' $appHost $devServer https://fonts.bunny.net"
            : "style-src 'self' 'unsafe-inline' https://fonts.bunny.net";

        $formAction = $isLocal
            ? "form-action 'self' $appHost http://localhost:8000"
            : "form-action 'self' $appHost https://checkout.stripe.com";

        $response->headers->set('Content-Security-Policy',
            "default-src 'self'; " .
            "$scriptSrc; " .
            "$styleSrc; " .
            "font-src 'self' https://fonts.bunny.net data:; " .
            "img-src 'self' data: https:; " .
            "$connectSrc; " .
            "$formAction; " .
            "frame-src https://www.youtube.com https://youtube.com; " .
            "frame-ancestors 'none'; " .
            "base-uri 'self'; " .
            "object-src 'none'"
        );

        return $response;
    }
}