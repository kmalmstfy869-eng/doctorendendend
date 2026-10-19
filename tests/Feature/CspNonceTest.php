<?php

use Illuminate\Support\Facades\File;

function cspNonceFromHeader($response): ?string
{
    $h = (string) $response->headers->get('Content-Security-Policy-Report-Only');

    return preg_match("/script-src[^;]*'nonce-([A-Za-z0-9+\/=]{16,})'/", $h, $m) ? $m[1] : null;
}

it('csp header has a fresh nonce, no unpkg, no unsafe-inline in script-src', function () {
    $a = $this->get('/login');
    $b = $this->get('/login');
    $h = (string) $a->headers->get('Content-Security-Policy-Report-Only');

    expect($h)->not->toContain('unpkg.com');
    expect($h)->not->toMatch("/script-src[^;]*'unsafe-inline'/");
    expect(cspNonceFromHeader($a))->not->toBeNull();
    expect(cspNonceFromHeader($a))->not->toBe(cspNonceFromHeader($b));
});

it('inline scripts on a rendered page carry the header nonce', function () {
    $r = $this->get('/login')->assertOk();
    $nonce = cspNonceFromHeader($r);
    expect($nonce)->not->toBeNull();
    preg_match_all('/<script(?![^>]*\ssrc=)(?![^>]*ld\+json)[^>]*>/i', $r->getContent(), $tags);
    foreach ($tags[0] as $tag) {
        expect($tag)->toContain('nonce="'.$nonce.'"');
    }
});

it('no inline script lacks a nonce, no inline handler and no unpkg remain in views', function () {
    $bad = [];
    foreach (File::allFiles(resource_path('views')) as $f) {
        if (! str_ends_with($f->getFilename(), '.blade.php')) {
            continue;
        }
        $c = file_get_contents($f->getPathname());
        $rel = str_replace(base_path().DIRECTORY_SEPARATOR, '', $f->getPathname());
        if (preg_match_all('/<script(?![^>]*\ssrc=)(?![^>]*\snonce=)(?![^>]*ld\+json)[^>]*>/i', $c, $m)) {
            $bad[] = $rel.' inline-script-no-nonce x'.count($m[0]);
        }
        $isNav = str_ends_with($rel, 'layouts'.DIRECTORY_SEPARATOR.'navigation.blade.php');
        if (! $isNav && preg_match_all('/\son(click|change|submit|input|load|error|keyup|keydown|focus|blur|mouseover|mouseout|mouseenter|mouseleave)\s*=/i', $c, $m2)) {
            $bad[] = $rel.' inline-handler x'.count($m2[0]);
        }
        if (str_contains($c, 'unpkg.com')) {
            $bad[] = $rel.' unpkg';
        }
    }
    expect($bad)->toBe([]);
});
