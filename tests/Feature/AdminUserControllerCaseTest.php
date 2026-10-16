<?php

use App\Http\Controllers\Admin\UserController;

it('admin routes reference UserController with correct case', function () {
    $src = file_get_contents(base_path('routes/admin.php'));
    expect(preg_match('/\buserController\b/', $src))->toBe(0);
    expect(class_exists(UserController::class))->toBeTrue();
});
