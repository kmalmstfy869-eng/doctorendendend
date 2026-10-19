<?php

function alpGuardFiles(string $root): array
{
    $out = [];
    foreach (['routes', 'app', 'bootstrap', 'resources/views'] as $d) {
        if (! is_dir($root.'/'.$d)) {
            continue;
        }
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$d, FilesystemIterator::SKIP_DOTS)) as $f) {
            if ($f->isFile() && str_ends_with($f->getFilename(), '.php')) {
                $out[str_replace('\\', '/', substr($f->getPathname(), strlen($root) + 1))] = (string) file_get_contents($f->getPathname());
            }
        }
    }

    return $out;
}

it('keeps the bundled alpine layouts unreachable from routes, controllers and other views', function () {
    $own = ['app/View/Components/AppLayout.php', 'app/View/Components/GuestLayout.php', 'resources/views/layouts/app.blade.php', 'resources/views/layouts/guest.blade.php', 'resources/views/layouts/navigation.blade.php', 'resources/views/dashboard.blade.php', 'resources/views/welcome.blade.php'];
    $bad = [];
    foreach (alpGuardFiles(dirname(__DIR__, 2)) as $path => $src) {
        if (in_array($path, $own, true)) {
            continue;
        }
        if (preg_match('/view\(\s*[\'"](welcome|dashboard|layouts\.app|layouts\.guest|layouts\.navigation)[\'"]|Route::view\([^)]*[\'"](welcome|dashboard)[\'"]|x-app-layout|x-guest-layout|@(extends|include)\(\s*[\'"]layouts\.(app|guest|navigation)[\'"]/', $src) === 1) {
            $bad[] = $path;
        }
    }
    expect($bad)->toBe([]);
});

it('loads the bundled alpine script only from the unreachable templates and never next to the csp partial', function () {
    $allowed = ['resources/views/layouts/app.blade.php', 'resources/views/layouts/guest.blade.php', 'resources/views/welcome.blade.php'];
    $bad = [];
    foreach (alpGuardFiles(dirname(__DIR__, 2)) as $path => $src) {
        $bundled = str_contains($src, 'resources/js/app.js');
        if ($bundled && ! in_array($path, $allowed, true)) {
            $bad[] = $path.' loads the bundle';
        }
        if ($bundled && str_contains($src, 'partials.alpine')) {
            $bad[] = $path.' loads both';
        }
    }
    expect($bad)->toBe([]);
});
