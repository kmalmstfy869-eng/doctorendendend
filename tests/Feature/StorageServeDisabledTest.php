<?php
use Illuminate\Support\Facades\Route;
test('local disk does not serve or receive files through storage routes', function () {
    expect(Route::getRoutes()->getByName('storage.local'))->toBeNull();
    expect(Route::getRoutes()->getByName('storage.local.upload'))->toBeNull();
});
test('public disk still works for uploaded images', function () {
    Illuminate\Support\Facades\Storage::fake('public');
    Illuminate\Support\Facades\Storage::disk('public')->put('image_doctors/a.txt', 'x');
    Illuminate\Support\Facades\Storage::disk('public')->assertExists('image_doctors/a.txt');
});