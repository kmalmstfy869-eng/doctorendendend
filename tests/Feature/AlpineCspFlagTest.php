<?php

it('keeps the standard build and the eval allowance when the flag is off', function () {
    config(['alpine.csp' => false]);
    expect(view('partials.alpine')->render())->toContain('npm/alpinejs@3.16.2')->not->toContain('alpinejs/csp');
    expect($this->get('/login')->headers->get('Content-Security-Policy'))->toContain("'unsafe-eval'");
});

it('uses the csp build and drops the eval allowance when the flag is on', function () {
    config(['alpine.csp' => true]);
    expect(view('partials.alpine')->render())->toContain('alpinejs/csp@3.16.2')->not->toContain('npm/alpinejs@');
    expect($this->get('/login')->headers->get('Content-Security-Policy'))->not->toContain('unsafe-eval');
});

it('loads alpine only through the shared partial', function (string $file) {
    expect(file_get_contents(base_path($file)))->toContain("@include('partials.alpine')")->not->toContain('alpinejs@3.16.2');
})->with(['resources/views/admin/layout/app.blade.php', 'resources/views/home/layout/app.blade.php', 'resources/views/doctor/layouts/app_clinc.blade.php', 'resources/views/components/doctor/dashboard/footer.blade.php']);
