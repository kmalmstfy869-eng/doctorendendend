<?php

use App\Http\Requests\Doctor\UpdateProfileRequest;
use Illuminate\Support\Facades\Validator;

function mapsValidator($value)
{
    $req = new UpdateProfileRequest;
    $rules = $req->rules();

    return Validator::make(['google_maps_url' => $value], ['google_maps_url' => $rules['google_maps_url']], $req->messages());
}

it('rejects a non-url google_maps_url', function () {
    $v = mapsValidator('not a link');

    expect($v->fails())->toBeTrue();
    expect($v->errors()->has('google_maps_url'))->toBeTrue();
});

it('accepts a google maps https url and null', function () {
    expect(mapsValidator('https://maps.app.goo.gl/abc123')->fails())->toBeFalse();
    expect(mapsValidator('https://www.google.com/maps/place/x')->fails())->toBeFalse();
    expect(mapsValidator(null)->fails())->toBeFalse();
});
