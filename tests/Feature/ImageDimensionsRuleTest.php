<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

function dimRules(string $cls, string $key): array {
    $req = new $cls();
    $r = $req->rules();
    return [$key => $r[$key]];
}

test('dim control normal image passes dimensions rule', function (string $cls, string $key) {
    $rules = dimRules($cls, $key);
    $f = UploadedFile::fake()->image('a.jpg', 800, 600);
    $v = Validator::make([$key => $f], [$key => array_values(array_filter($rules[$key], fn ($x) => is_string($x) && str_starts_with($x, 'dimensions')))]);
    expect($v->passes())->toBeTrue();
})->with([
    [\App\Http\Requests\StoreDoctorRequest::class, 'doctor_image'],
    [\App\Http\Requests\SubscribeDoctor::class, 'doctor_image'],
    [\App\Http\Requests\UpdateDoctor::class, 'doctor_image'],
    [\App\Http\Requests\Doctor\UpdateProfileRequest::class, 'doctor_image'],
    [\App\Http\Requests\StoreDoctorRequest::class, 'clinic_images.*'],
    [\App\Http\Requests\SubscribeDoctor::class, 'clinic_images.*'],
    [\App\Http\Requests\UpdateDoctor::class, 'clinic_images.*'],
    [\App\Http\Requests\Doctor\UpdateProfileRequest::class, 'clinic_images.*'],
]);

test('dim huge image is rejected by rules', function (string $cls, string $key) {
    $rules = dimRules($cls, $key);
    $dimRules = array_values(array_filter($rules[$key], fn ($x) => is_string($x) && str_starts_with($x, 'dimensions')));
    expect($dimRules)->not->toBeEmpty();
    $f = UploadedFile::fake()->image('big.jpg', 9000, 9000);
    $data = str_ends_with($key, '.*') ? [substr($key, 0, -2) => [$f]] : [$key => $f];
    $v = Validator::make($data, [$key => $dimRules]);
    expect($v->fails())->toBeTrue();
})->with([
    [\App\Http\Requests\StoreDoctorRequest::class, 'doctor_image'],
    [\App\Http\Requests\SubscribeDoctor::class, 'doctor_image'],
    [\App\Http\Requests\UpdateDoctor::class, 'doctor_image'],
    [\App\Http\Requests\Doctor\UpdateProfileRequest::class, 'doctor_image'],
    [\App\Http\Requests\StoreDoctorRequest::class, 'clinic_images.*'],
    [\App\Http\Requests\SubscribeDoctor::class, 'clinic_images.*'],
    [\App\Http\Requests\UpdateDoctor::class, 'clinic_images.*'],
    [\App\Http\Requests\Doctor\UpdateProfileRequest::class, 'clinic_images.*'],
]);
