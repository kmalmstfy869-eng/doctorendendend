<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

it('has no css or js link without a version', function () {
    $bad = [];
    foreach (File::allFiles(resource_path('views')) as $f) {
        if (! str_ends_with($f->getFilename(), '.php')) {
            continue;
        }
        foreach (file($f->getPathname()) as $n => $line) {
            if (preg_match("~\{\{\s*asset\(.(?:js|css)/[^)]+\)\s*\}\}(?!\?v=)~", $line)) {
                $bad[] = $f->getFilename().':'.($n + 1);
            }
        }
    }
    expect($bad)->toBeEmpty();
});

it('renders the version directive with the file time', function () {
    $html = Blade::render('@assetv("css/admin/admin.css") versioned-check', [], true);
    expect($html)->toContain('css/admin/admin.css?v=')->toMatch("~admin\.css\?v=[0-9]+~");
});
