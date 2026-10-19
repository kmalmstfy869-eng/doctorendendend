<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

test('csp does not allow cdn tailwindcss and keeps other hosts', function () {
    $mw = new SecurityHeaders();
    $r = $mw->handle(Request::create('/'), fn ($req) => new Response('ok'));
    $csp = $r->headers->get('Content-Security-Policy-Report-Only');
    expect($csp)->not->toContain('cdn.tailwindcss.com');
    expect($csp)->toContain('https://cdn.jsdelivr.net');
    expect($csp)->toContain('https://cdnjs.cloudflare.com');
    expect($csp)->not->toContain('https://unpkg.com');
});
