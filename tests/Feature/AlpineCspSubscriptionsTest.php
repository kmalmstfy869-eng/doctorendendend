<?php

function alpSubRead(string $rel): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$rel);
}

it('has no expression the CSP build rejects in the subscriptions page', function () {
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', alpSubRead('resources/views/admin/subscriptions/index.blade.php'), $m);
    expect(array_values(array_filter($m[1], fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)/', $e) === 1)))->toBe([]);
});

it('registers the subscription components through Alpine.data with bare names', function () {
    $blade = alpSubRead('resources/views/admin/subscriptions/index.blade.php');
    $js = alpSubRead('public/js/admin/subscriptions.js');
    foreach (['apSubAdd', 'apSubChange', 'apSubRenew'] as $n) {
        expect($blade)->toContain('x-data="'.$n.'"')->not->toContain($n.'()');
        expect($js)->toContain("reg('".$n."'")->not->toContain('window.'.$n);
    } expect($js)->toContain('alpine:init');
});

it('passes raw dataset text to the modal events and parses it in the receivers', function () {
    expect(alpSubRead('resources/views/admin/subscriptions/index.blade.php'))->not->toContain('JSON.parse');
    expect(substr_count(alpSubRead('public/js/admin/subscriptions.js'), "typeof s === 'string'"))->toBe(2);
});
