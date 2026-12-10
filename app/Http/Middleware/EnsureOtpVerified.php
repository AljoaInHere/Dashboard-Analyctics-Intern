<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOtpVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && is_null($user->email_verified_at)) {
            if (! $request->routeIs('otp.*') && ! $request->routeIs('logout')) {
                return redirect()->route('otp.notice');
            }
        }

        return $next($request);
    }
}