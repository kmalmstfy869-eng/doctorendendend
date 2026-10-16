<?php

use Illuminate\Contracts\Validation\UncompromisedVerifier;
use Illuminate\Validation\NotPwnedVerifier;

it('control: the uncompromised verifier resolves to the core implementation', function () {
    expect(app(UncompromisedVerifier::class))->toBeInstanceOf(NotPwnedVerifier::class);
});

it('uses a short timeout for the pwned passwords check', function () {
    $verifier = app(UncompromisedVerifier::class);
    $timeout = (new ReflectionProperty($verifier, 'timeout'))->getValue($verifier);

    expect($timeout)->toBeInt()->toBeLessThanOrEqual(5);
});
