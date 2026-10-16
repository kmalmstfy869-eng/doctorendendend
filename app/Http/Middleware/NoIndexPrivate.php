<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoIndexPrivate
{
    private const PATTERNS = [
        'admin', 'admin/*',
        'clinic', 'clinic/*',
        'doctor', 'doctor/*',
        'login', 'register', 'forgot-password', 'reset-password/*', 'confirm-password',
        'verify-email', 'verify-email/*', 'email/change/*',
        'profile', 'profile/*',
        'jobs/create', 'jobs/*/edit',
        'ratings',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is(self::PATTERNS) && ! $response->headers->has('X-Robots-Tag')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}