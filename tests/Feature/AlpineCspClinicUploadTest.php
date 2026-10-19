<?php

function alpUpRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the file upload modal', function () {
    $src = alpUpRead('resources/views/components/doctor/clinic/file-upload-modal.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    $bare = array_map(fn ($e) => preg_replace("/'[^']*'/u", "''", $e), $m[1]);
    expect(array_values(array_filter($bare, fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\|\||\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)/', $e) === 1)))->toBe([]);
});
it('registers the upload modal through Alpine.data and reads its state from data attributes', function () {
    $js = alpUpRead('public/js/clinic/alpine-components.js');
    $v = alpUpRead('resources/views/components/doctor/clinic/file-upload-modal.blade.php');
    expect($js)->toContain("Alpine.data('pfUpload'")->toContain('d.initialPatient');
    expect($v)->toContain('x-data="pfUpload"')->toContain('data-initial-patient=')->toContain('data-open=')->not->toContain('@js(');
});
it('keeps the upload modal markup hooks intact', function () {
    $v = alpUpRead('resources/views/components/doctor/clinic/file-upload-modal.blade.php');
    expect($v)->toContain('x-ref="form"')->toContain('@pf-upload-open.window="openModal"')->toContain('@submit="submit"')->toContain('@change="pick"')->toContain('data-patient-search-id');
});
