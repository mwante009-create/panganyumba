<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SecurityHeadersMiddleware
 *
 * Adds defensive HTTP security headers to every web response:
 *
 *  - X-Content-Type-Options:    Prevents MIME-type sniffing.
 *  - X-Frame-Options:           Blocks clickjacking via <iframe>.
 *  - Referrer-Policy:           Limits referrer info leakage.
 *  - Permissions-Policy:        Restricts access to browser features.
 *  - Strict-Transport-Security: Forces HTTPS in production (skip on local).
 *  - X-XSS-Protection:          Legacy XSS filter hint (belt-and-braces).
 */
class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Prevent browser from caching authenticated pages.
        // This ensures the back button after logout shows the login page,
        // not a stale cached dashboard.
        if ($request->hasSession() && $request->user()) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        // Only send HSTS on HTTPS connections (avoids issues on local dev)
        if ($request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
