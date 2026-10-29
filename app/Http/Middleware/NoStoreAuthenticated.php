<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NoStoreAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user()
            && ! $response instanceof BinaryFileResponse
            && ! $response instanceof StreamedResponse) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}