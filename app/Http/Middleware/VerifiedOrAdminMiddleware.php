<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifiedOrAdminMiddleware
{
    /** Allow system administrators to use protected workflows without email verification. */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->hasRole('admin') || $user->hasVerifiedEmail())) {
            return $next($request);
        }

        return redirect()->route('verification.notice');
    }
}
