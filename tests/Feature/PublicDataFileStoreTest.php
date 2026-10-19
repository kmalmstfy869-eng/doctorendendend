<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\get;

it('public pages survive a real file cache store', function () {
    $p = sys_get_temp_dir().'/pdcf_'.uniqid();
    config(['cache.stores.file.path' => $p, 'cache.default' => 'file']);
    Cache::forgetDriver('file');
    try {
        foreach (['/doctors', '/doctors', '/', '/'] as $u) {
            get($u)->assertOk();
        }
    } finally {
        File::deleteDirectory($p);
    }
});
