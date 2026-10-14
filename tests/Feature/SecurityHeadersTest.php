<?php
test('responses carry baseline security headers', function () {
    $r = $this->get('/login');
    $r->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    $r->assertHeader('X-Content-Type-Options', 'nosniff');
    $r->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $r->assertHeader('Permissions-Policy');
});
test('unknown route 404 also carries security headers', function () {
    $this->get('/definitely-not-a-route-xyz')->assertNotFound()->assertHeader('X-Frame-Options', 'SAMEORIGIN');
});