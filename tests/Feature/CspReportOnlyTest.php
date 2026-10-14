<?php

it('sends a report-only CSP header and does not enforce', function () {
    $r = $this->get('/login');
    $csp = $r->headers->get('Content-Security-Policy-Report-Only');
    expect($csp)->not->toBeNull();
    expect($csp)->toContain("object-src 'none'");
    expect($csp)->toContain("frame-ancestors 'self'");
    expect($r->headers->has('Content-Security-Policy'))->toBeFalse();
});