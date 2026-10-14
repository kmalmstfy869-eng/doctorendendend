<?php

use App\Support\TrustedHosts;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Exception\SuspiciousOperationException;

function thHost(array $patterns, string $url): string
{
    Request::setTrustedHosts($patterns);

    try {
        return Request::create($url)->getHost();
    } catch (SuspiciousOperationException $e) {
        return 'REJECTED';
    } finally {
        Request::setTrustedHosts([]);
    }
}

it('th trust hosts middleware is registered globally', function () {
    $mw = app(\Illuminate\Contracts\Http\Kernel::class)->getGlobalMiddleware();
    expect(in_array(TrustHosts::class, $mw, true))->toBeTrue();
});

it('th local list accepts localhost and 127.0.0.1 only', function () {
    $p = TrustedHosts::patterns('localhost,127.0.0.1', null);
    expect(thHost($p, 'http://localhost:8000/x'))->toBe('localhost');
    expect(thHost($p, 'http://127.0.0.1:8000/x'))->toBe('127.0.0.1');
    expect(thHost($p, 'http://evil.test/x'))->toBe('REJECTED');
    expect(thHost($p, 'http://localhost.evil.test/x'))->toBe('REJECTED');
    expect(thHost($p, 'http://www.localhost/x'))->toBe('REJECTED');
});

it('th production list is explicit with no implicit subdomains', function () {
    $p = TrustedHosts::patterns('Example.com, www.example.com', null);
    expect(thHost($p, 'https://example.com/x'))->toBe('example.com');
    expect(thHost($p, 'https://www.example.com/x'))->toBe('www.example.com');
    expect(thHost($p, 'https://sub.example.com/x'))->toBe('REJECTED');
    expect(thHost($p, 'https://example.com.evil.test/x'))->toBe('REJECTED');
    expect(thHost($p, 'https://exampleXcom/x'))->toBe('REJECTED');
});

it('th empty list falls back to app url host and never fails open', function () {
    $p = TrustedHosts::patterns(null, 'https://shop.test');
    expect(thHost($p, 'https://shop.test/x'))->toBe('shop.test');
    expect(thHost($p, 'https://evil.test/x'))->toBe('REJECTED');
    expect(thHost(TrustedHosts::patterns('', null), 'http://localhost/x'))->toBe('REJECTED');
    expect(thHost(TrustedHosts::patterns('.*,example.com', null), 'http://evil.test/x'))->toBe('REJECTED');
});

it('th middleware hosts come from security config only', function () {
    app(\Illuminate\Contracts\Http\Kernel::class);
    config(['security.trusted_hosts' => ['^a\.test$']]);
    expect(app(TrustHosts::class)->hosts())->toBe(['^a\.test$']);
    config(['security.trusted_hosts' => TrustedHosts::patterns('localhost', null)]);
    expect(config('security.trusted_hosts'))->toBeArray()->not->toBeEmpty();
});