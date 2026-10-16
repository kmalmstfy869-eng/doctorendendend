<?php

it('control: finance view still loads its script', function () {
    $p = resource_path('views/admin/finance/index.blade.php');
    expect(is_file($p))->toBeTrue();
    expect(file_get_contents($p))->toContain('js/admin/finance.js');
});

it('has no unguarded filemtime calls in views', function () {
    $bad = [];
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(resource_path('views'), FilesystemIterator::SKIP_DOTS)
    );

    foreach ($it as $f) {
        if (! $f->isFile()) {
            continue;
        }

        $n = preg_match_all('/(?<!@)filemtime\(/', (string) file_get_contents($f->getPathname()));

        if ($n > 0) {
            $bad[] = str_replace('\\', '/', $f->getPathname()).' x'.$n;
        }
    }

    expect($bad)->toBe([]);
});
