<?php

function alpClRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the file viewer and the files list', function () {
    $src = alpClRead('resources/views/components/doctor/clinic/file-viewer-modal.blade.php').alpClRead('resources/views/doctor/clinic/files/_list.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    expect(array_values(array_filter($m[1], fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|document|window|console)\b|=>|`|\.\.\.|;|\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)/', $e) === 1)))->toBe([])->and($src)->not->toContain('file.url : null');
});
it('registers the viewer through Alpine.data and parses the raw dataset text', function () {
    $js = alpClRead('public/js/clinic/alpine-components.js');
    $v = alpClRead('resources/views/components/doctor/clinic/file-viewer-modal.blade.php');
    expect($js)->toContain("Alpine.data('pfViewer'")->toContain('alpine:init')->toContain("typeof f === 'string'");
    expect($v)->toContain('x-data="pfViewer"')->not->toContain('pfViewer()');
    $l = alpClRead('resources/views/doctor/clinic/files/_list.blade.php');
    expect($l)->toContain('data-file=')->toContain('$el.dataset.file')->not->toContain('@js(');
});
it('loads the clinic components script before Alpine in the clinic layout', function () {
    $l = alpClRead('resources/views/doctor/layouts/app_clinc.blade.php');
    expect(strpos($l, 'js/clinic/alpine-components.js'))->toBeInt()->toBeLessThan(strpos($l, "@include('partials.alpine')"));
});
