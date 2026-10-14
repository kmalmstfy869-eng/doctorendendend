<?php

use App\Http\Middleware\admin;
use Illuminate\Http\Request;

it('aborts 403 instead of 500 when no user is authenticated', function () {
    $req = Request::create('/x', 'GET');
    expect(fn () => (new admin)->handle($req, fn () => response('ok')))
        ->toThrow(\Symfony\Component\HttpKernel\Exception\HttpException::class);
});