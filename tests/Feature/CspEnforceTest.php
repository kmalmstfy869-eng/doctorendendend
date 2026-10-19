<?php

it('enforced csp header exists with nonce, no unsafe-inline, no unpkg', function () {
    $h = (string) $this->get('/login')->headers->get('Content-Security-Policy');

    expect($h)->toContain("script-src 'self' 'nonce-");
    expect($h)->not->toMatch("/script-src[^;]*'unsafe-inline'/");
    expect($h)->not->toContain('unpkg.com');
    expect($h)->toContain("object-src 'none'");
});

it('enforced and report-only headers carry the same nonce and it changes per request', function () {
    $r1 = $this->get('/login')->assertOk();
    $r2 = $this->get('/login')->assertOk();
    preg_match("/'nonce-([^']+)'/", (string) $r1->headers->get('Content-Security-Policy'), $a);
    preg_match("/'nonce-([^']+)'/", (string) $r1->headers->get('Content-Security-Policy-Report-Only'), $b);
    preg_match("/'nonce-([^']+)'/", (string) $r2->headers->get('Content-Security-Policy'), $c);

    expect($a[1] ?? null)->not->toBeNull();
    expect($a[1])->toBe($b[1] ?? 'x');
    expect($c[1] ?? null)->not->toBe($a[1]);
});
