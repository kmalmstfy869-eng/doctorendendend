<?php

function alpCfRead(string $rel): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$rel);
}

it('uses data-confirm instead of an inline confirm expression in the storage forms', function () {
    foreach (['restore.blade.php', 'partials/_restore_btn.blade.php', 'partials/_run_button.blade.php'] as $f) {
        expect(alpCfRead('resources/views/admin/storage/'.$f))->not->toContain('confirm(')->not->toContain('preventDefault');
    } expect(alpCfRead('resources/views/admin/storage/partials/_restore_btn.blade.php'))->toContain('data-confirm=')->toContain('x-data="busyForm"')->toContain('@submit="markBusy"');
    expect(alpCfRead('resources/views/admin/storage/partials/_run_button.blade.php'))->toContain('data-confirm=')->toContain('x-data="busyForm"')->toContain('@submit="markBusy"');
    expect(alpCfRead('resources/views/admin/storage/restore.blade.php'))->toContain('data-confirm=')->toContain('x-data="busyForm"')->toContain('@submit="markBusy"');
});

it('registers the busyForm component and only sets busy when the confirm was accepted', function () {
    $js = alpCfRead('public/js/core/csp-handlers.js');
    expect($js)->toContain("Alpine.data('busyForm'")->toContain('alpine:init')->toContain('defaultPrevented');
});
