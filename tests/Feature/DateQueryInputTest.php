<?php

use App\Models\{Doctor,User,Plan,Subscription};
use Illuminate\Support\Facades\DB;

function dqDoctorUser(): User {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>'dqa','slug'=>'dqa']);
    $s = DB::table('specialties')->insertGetId(['name'=>'dqs','title'=>'dqs','logo'=>'x.png','slug'=>'dqs']);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return $u;
}

test('dq control valid dates return 200', function () {
    $u = dqDoctorUser();
    $this->actingAs($u)->get('/clinic/slots?date=2026-10-14')->assertOk();
    $this->actingAs($u)->get('/clinic/payments?from=2026-10-01&to=2026-10-31')->assertOk();
});

test('dq bad query input does not cause 500', function (string $uri) {
    $u = dqDoctorUser();
    $this->actingAs($u)->get($uri)->assertOk();
})->with([
    '/clinic/slots?date=abc',
    '/clinic/slots?date[]=x',
    '/clinic/payments?from=abc',
    '/clinic/payments?from[]=x',
    '/clinic/payments?to[]=x',
    '/clinic/payments?q[]=x',
]);
