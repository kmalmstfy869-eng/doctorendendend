<?php

use function Pest\Laravel\get;

it('rbt control: home still answers 200', function () {
    get('/')->assertOk();
});

it('rbt robots.txt is plain text and blocks the private paths', function () {
    $r = get('/robots.txt')->assertOk();
    expect($r->headers->get('Content-Type'))->toContain('text/plain');
    $body = $r->getContent();
    foreach (['/admin/', '/clinic/', '/doctor/', '/login', '/register', '/forgot-password', '/reset-password', '/confirm-password', '/verify-email', '/profile'] as $p) {
        expect($body)->toContain('Disallow: ' . $p . "\n");
    }
});

it('rbt robots.txt never blocks the public doctors pages', function () {
    $lines = preg_split('/\R/', get('/robots.txt')->assertOk()->getContent());
    expect($lines)->toContain('Disallow: /doctor/');
    expect($lines)->not->toContain('Disallow: /doctors');
    expect($lines)->not->toContain('Disallow: /doctor');
});

it('rbt robots.txt sitemap line comes from app url', function () {
    config(['app.url' => 'https://example.test']);
    expect(get('/robots.txt')->assertOk()->getContent())->toContain("Sitemap: https://example.test/sitemap.xml\n");
});