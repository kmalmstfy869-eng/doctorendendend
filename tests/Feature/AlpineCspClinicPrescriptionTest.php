<?php

function alpRxRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the prescription form', function () {
    $src = alpRxRead('resources/views/components/doctor/clinic/prescription-form.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    $bare = array_map(fn ($e) => preg_replace("/'[^']*'/u", "''", $e), $m[1]);
    expect(array_values(array_filter($bare, fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\|\||\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)|\$el\b|(?<![\w.])med\./', $e) === 1)))->toBe([]);
});
it('registers the prescription form through Alpine.data and reads its state from data attributes', function () {
    $js = alpRxRead('public/js/clinic/alpine-components.js');
    $v = alpRxRead('resources/views/components/doctor/clinic/prescription-form.blade.php');
    expect($js)->toContain("Alpine.data('prescriptionForm'")->toContain('d.meds')->toContain('get medRows()');
    expect($v)->toContain('x-data="prescriptionForm"')->toContain('data-meds=')->toContain('data-fields=')->toContain('data-errors=')->toContain('x-for="r in medRows"')->not->toContain('@js(')->not->toContain('(med, i) in')->not->toContain('x-init="rxInit()"');
});
it('keeps the prescription form markup hooks intact', function () {
    $v = alpRxRead('resources/views/components/doctor/clinic/prescription-form.blade.php');
    expect($v)->toContain('x-ref="rxForm"')->toContain('@bq-rx-create.window="openCreatePrescription"')->toContain('@bq-rx-edit.window="onEdit"')->toContain('data-rx-med-name')->toContain('data-patient-search-id')->toContain('name="_prescription_editing"')->toContain("'medications['");
});
