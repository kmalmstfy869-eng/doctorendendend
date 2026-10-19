<?php

function alpVfRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the visit form', function () {
    $src = alpVfRead('resources/views/components/doctor/clinic/visit-form.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    $bare = array_map(fn ($e) => preg_replace("/'[^']*'/u", "''", $e), $m[1]);
    expect(array_values(array_filter($bare, fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\|\||\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)|\$el\b/', $e) === 1)))->toBe([]);
});
it('registers the visit form through Alpine.data and reads its state from data attributes', function () {
    $js = alpVfRead('public/js/clinic/alpine-components.js');
    $v = alpVfRead('resources/views/components/doctor/clinic/visit-form.blade.php');
    expect($js)->toContain("Alpine.data('visitForm'")->toContain('d.fields')->toContain('d.initialPatient');
    expect($v)->toContain('x-data="visitForm"')->toContain('data-fields=')->toContain('data-errors=')->toContain('data-update-template=')->not->toContain('@js(')->not->toContain('x-init=');
});
it('keeps the visit form markup hooks intact', function () {
    $v = alpVfRead('resources/views/components/doctor/clinic/visit-form.blade.php');
    expect($v)->toContain('x-ref="form"')->toContain('@click="openCreate()"')->toContain('{{ $slot }}')->toContain('data-patient-search-id')->toContain('name="_visit_editing"')->toContain('name="_form"')->toContain('@input="growEvent"');
});
