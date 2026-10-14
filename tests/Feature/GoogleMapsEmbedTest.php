<?php
use App\Models\{Doctor,User,Plan,Subscription};
use Illuminate\Support\Facades\DB;
function gmeDoctor(string $url): Doctor {
    $k = uniqid();
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'5','consultation_price'=>100,'status'=>'approved','address'=>'Cairo','google_maps_url'=>$url]);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return $d;
}
function gmeSrcs(Doctor $d, $t): array {
    $r = $t->get('/doctors/'.$d->id);
    $r->assertOk();
    preg_match_all('/<iframe[^>]*\ssrc="([^"]*)"/', $r->getContent(), $m);
    return array_map('html_entity_decode', $m[1]);
}
test('gme control: real embed url is used as iframe src', function () {
    $url = 'https://www.google.com/maps/embed?pb=abc';
    expect(gmeSrcs(gmeDoctor($url), $this))->toContain($url);
});
test('gme non-embed google urls never reach the iframe', function (string $url) {
    expect(gmeSrcs(gmeDoctor($url), $this))->not->toContain($url);
})->with(['https://www.google.com/search?q=x&z=/maps/embed', 'https://maps.app.goo.gl/abc?x=/maps/embed']);