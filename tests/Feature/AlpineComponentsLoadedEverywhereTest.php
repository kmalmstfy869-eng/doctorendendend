<?php

use Illuminate\Support\Facades\File;

it('loads alpine-components before partials.alpine in the shared layouts', function () {
    foreach (['admin/layout/app', 'components/doctor/dashboard/footer', 'home/layout/app'] as $v) {
        $src = File::get(resource_path('views/'.$v.'.blade.php'));
        $a = strpos($src, "@assetv('js/clinic/alpine-components.js')");
        $b = strpos($src, "@include('partials.alpine')");
        expect($a)->not->toBeFalse($v.' missing alpine-components');
        expect($a)->toBeLessThan($b);
        expect(substr_count($src, 'alpine-components'))->toBe(1);
    }
});
