<?php

it('sends report-only and enforced CSP headers with the same policy', function () {
    $r = $this->get('/login');
    $csp = $r->headers->get('Content-Security-Policy-Report-Only');
    expect($csp)->not->toBeNull();
    expect($csp)->toContain("object-src 'none'");
    expect($csp)->toContain("frame-ancestors 'self'");
    expect($r->headers->get('Content-Security-Policy'))->toBe($csp);
});