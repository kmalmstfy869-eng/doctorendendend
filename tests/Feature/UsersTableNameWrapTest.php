<?php

test('admin users table name cell keeps words whole', function () {
    $css = file_get_contents(dirname(__DIR__, 2).'/public/css/admin/admin.css');
    preg_match('/^\.user-data strong\s*\{([^}]*)\}/m', $css, $m);
    expect($m[1] ?? '')->toContain('overflow-wrap: normal')->toContain('word-break: normal');
});
