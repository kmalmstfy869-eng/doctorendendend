<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('keeps only https google maps urls for google_maps_url', function () {
    $n = uniqid();
    $a = DB::table('areas')->insertGetId(['name' => "a$n", 'slug' => "a$n"]);
    $sp = DB::table('specialties')->insertGetId(['name' => "s$n", 'title' => "s$n", 'logo' => 'x.png', 'slug' => "s$n"]);
    $u = User::factory()->create(['role' => 'doctor']);
    $d = Doctor::create(['user_id' => $u->id, 'area_id' => $a, 'specialty_id' => $sp, 'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved']);

    $bad = ['javascript:alert(1)', 'https://evil.com/maps/embed', 'http://www.google.com/maps/embed?pb=x', 'https://www.google.com@evil.com/maps', 'data:text/html,x'];
    foreach ($bad as $url) {
        $d->google_maps_url = $url;
        $d->save();
        expect($d->fresh()->google_maps_url)->toBeNull();
    }

    $good = ['https://www.google.com/maps/embed?pb=abc', 'https://maps.app.goo.gl/abc123', 'https://maps.google.com/maps?q=x&output=embed'];
    foreach ($good as $url) {
        $d->google_maps_url = $url;
        $d->save();
        expect($d->fresh()->google_maps_url)->toBe($url);
    }

    DB::table('doctors')->where('id', $d->id)->update(['google_maps_url' => 'javascript:alert(1)']);
    expect($d->fresh()->google_maps_url)->toBeNull();
});