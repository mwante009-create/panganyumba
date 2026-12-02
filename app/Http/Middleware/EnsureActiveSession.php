<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures a browser session cannot continue to use an account which has
 * subsequently been disabled.  It also gives every authenticated response
 * explicit no-cache headers, so the browser cannot reveal a stale screen
 * after logout with its Back button.
 */
class EnsureActiveSession
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $user = $request->user();

        // Bind one web session to exactly one account. A mismatched value
        // means an old/shared session was reused, so it must never continue.
        if ($user && $request->hasSession()) {
            $sessionUserId = $request->session()->get('authenticated_user_id');

            if ($sessionUserId !== null && (int) $sessionUserId !== (int) $user->getKey()) {
                auth()->guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors(['email' => 'Session yako imeisha. Tafadhali ingia tena.'])
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            }

            // Supports sessions created before this safeguard was deployed.
            $request->session()->put('authenticated_user_id', $user->getKey());
        }

        if ($user && ! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akaunti yako imezimwa. Tafadhali wasiliana na msimamizi.'])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        $response = $next($request);

        if ($user) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}
