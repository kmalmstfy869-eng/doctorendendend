<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

function cfIp(string $peer, string $xff): string
{
    Route::get('/__ip_probe', fn (Request $r) => response($r->ip()));

    return test()->withServerVariables(['REMOTE_ADDR' => $peer])->withHeaders(['X-Forwarded-For' => $xff])->get('/__ip_probe')->getContent();
}

it('trusts the forwarded ip from a Cloudflare peer', fn () => expect(cfIp('172.69.1.1', '203.0.113.9'))->toBe('203.0.113.9'));
it('ignores a spoofed leftmost entry behind Cloudflare', fn () => expect(cfIp('172.69.1.1', '1.2.3.4, 203.0.113.9'))->toBe('203.0.113.9'));
it('ignores forwarded headers from a non-Cloudflare peer', fn () => expect(cfIp('198.51.100.7', '203.0.113.9'))->toBe('198.51.100.7'));
