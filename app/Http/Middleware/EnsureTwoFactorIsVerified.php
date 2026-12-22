<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->two_factor_enabled && ! $request->session()->has('two_factor_passed_at')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Vui lòng hoàn tất xác thực hai lớp.',
                    'redirect' => route('two-factor.challenge'),
                ], 403);
            }

            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
