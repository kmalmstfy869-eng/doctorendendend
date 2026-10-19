<?php

function alpMdRead(string $rel): string
{
    $p = dirname(__DIR__, 2).'/'.$rel;

    return is_file($p) ? (string) file_get_contents($p) : '';
}
it('has no expression the CSP build rejects in the shared modal component', function () {
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', alpMdRead('resources/views/components/modal.blade.php'), $m);
    $bare = array_map(fn ($e) => preg_replace("/'[^']*'/u", "''", $e), $m[1]);
    expect(array_values(array_filter($bare, fn ($e) => preg_match('/\b(Math|Number|String|JSON|document|window|console)\b|=>|`|\.\.\.|;|\|\||\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)|\$el\b|@js/', $e) === 1)))->toBe([]);
});
it('registers the shared modal through Alpine.data and keeps its events', function () {
    $js = alpMdRead('public/js/clinic/alpine-components.js');
    $v = alpMdRead('resources/views/components/modal.blade.php');
    expect($js)->toContain("Alpine.data('modalDialog'")->toContain('onTab')->toContain('onPrev');
    expect($v)->toContain('x-data="modalDialog"')->toContain('data-name=')->toContain('data-focusable=')->toContain('x-on:open-modal.window="onOpen"')->toContain('x-on:close.stop="hide"')->toContain('x-on:keydown.tab.prevent="onTab"');
});
it('has no blade js payload inside any alpine attribute in any view', function () {
    $bad = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__, 2).'/resources/views'));
    foreach ($it as $f) {
        if (! $f->isFile() || ! str_ends_with($f->getFilename(), '.php')) {
            continue;
        } preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', (string) file_get_contents($f->getPathname()), $m);
        foreach ($m[1] as $e) {
            if (str_contains($e, '@js(')) {
                $bad[] = $f->getFilename().': '.substr($e, 0, 60);
            }
        }
    } expect($bad)->toBe([]);
});
