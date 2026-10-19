<?php

function alpExtRead(string $rel): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$rel);
}

it('has no expression the CSP build rejects in the storage subscriptions page', function () {
    $src = alpExtRead('resources/views/admin/subscriptions/storage-subscriptions.blade.php').alpExtRead('resources/views/admin/subscriptions/partials/ext-picker.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    expect(array_values(array_filter($m[1], fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|undefined|document|window|console)\b|=>|`|\.\.\.|;|\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)/', $e) === 1)))->toBe([]);
});

it('registers the storage components through Alpine.data with bare names', function () {
    $blade = alpExtRead('resources/views/admin/subscriptions/storage-subscriptions.blade.php');
    $js = alpExtRead('public/js/admin/extra-storage.js');
    foreach (['apExtAdd', 'apExtChange', 'apExtRenew'] as $n) {
        expect($blade)->toContain('x-data="'.$n.'"')->not->toContain($n.'()');
        expect($js)->toContain("reg('".$n."'")->not->toContain('window.'.$n);
    } expect($js)->toContain('alpine:init');
});

it('passes raw dataset text to the modal events and parses it in the receivers', function () {
    expect(alpExtRead('resources/views/admin/subscriptions/storage-subscriptions.blade.php'))->not->toContain('JSON.parse');
    $js = alpExtRead('public/js/admin/extra-storage.js');
    expect(substr_count($js, "typeof s === 'string'"))->toBe(2);
    expect(substr_count($js, "typeof detail === 'string'"))->toBe(1);
});
