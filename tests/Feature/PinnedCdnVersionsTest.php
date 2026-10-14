<?php

it('has no unpinned CDN script versions in views', function () {
    $bad = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views')));
    foreach ($it as $f) {
        if (! $f->isFile() || ! str_ends_with($f->getFilename(), '.php')) { continue; }
        $c = file_get_contents($f->getPathname());
        if (preg_match('#(@3\.x\.x|@latest|npm/chart\.js")#', $c)) { $bad[] = $f->getFilename(); }
    }
    expect($bad)->toBe([]);
});