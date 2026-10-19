<?php

function alpInRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the invoice form', function () {
    $src = alpInRead('resources/views/components/doctor/clinic/invoice-form.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    $bare = array_map(fn ($e) => preg_replace("/'[^']*'/u", "''", $e), $m[1]);
    expect(array_values(array_filter($bare, fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\|\||\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)/', $e) === 1)))->toBe([]);
});
it('registers the invoice form through Alpine.data and reads its state from data attributes', function () {
    $js = alpInRead('public/js/clinic/alpine-components.js');
    $v = alpInRead('resources/views/components/doctor/clinic/invoice-form.blade.php');
    expect($js)->toContain("Alpine.data('invoiceForm'")->toContain('d.errors')->toContain('d.fields');
    expect($v)->toContain('x-data="invoiceForm"')->toContain('data-errors=')->toContain('data-fields=')->toContain('data-open=')->not->toContain('@js(');
});
it('keeps the invoice form markup hooks intact', function () {
    $v = alpInRead('resources/views/components/doctor/clinic/invoice-form.blade.php');
    expect($v)->toContain('x-ref="form"')->toContain('@click="openCreate()"')->toContain('data-patient-search-id')->toContain('name="amount"')->toContain('name="party"');
});
