<?php

test("cdn tags have sri integrity and crossorigin", function () {
    $bad = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path("views")));
    foreach ($it as $f) {
        if (!str_ends_with($f->getFilename(), ".blade.php")) continue;
        foreach (file($f->getPathname()) as $i => $line) {
            if (preg_match("#<(script|link)[^>]*(src|href)=.https://(cdn\\.jsdelivr\\.net|cdnjs\\.cloudflare\\.com|unpkg\\.com)/#", $line) && (!str_contains($line, "integrity=\"sha384-") || !str_contains($line, "crossorigin"))) {
                $bad[] = $f->getFilename() . ":" . ($i + 1);
            }
        }
    }
    expect($bad)->toBe([]);
});
