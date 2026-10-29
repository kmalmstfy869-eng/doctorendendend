<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

it('adds one year HSTS on secure requests only', function () {
    $mw = new SecurityHeaders;
    $next = fn () => new Response('ok');

    $secure = $mw->handle(Request::create('https://binatabib.com/', 'GET', [], [], [], ['HTTPS' => 'on']), $next);
    expect($secure->headers->get('Strict-Transport-Security'))->toBe('max-age=31536000');

    $plain = $mw->handle(Request::create('http://binatabib.com/', 'GET'), $next);
    expect($plain->headers->has('Strict-Transport-Security'))->toBeFalse();
});