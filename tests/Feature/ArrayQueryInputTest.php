<?php

use App\Models\{Doctor,User,Plan,Subscription};
use Illuminate\Support\Facades\DB;

function arqUser(string $role): User {
    $u = User::factory()->create(['role'=>$role,'email_verified_at'=>now()]);
    if ($role !== 'doctor') { return $u; }
    $a = DB::table('areas')->insertGetId(['name'=>'arqa','slug'=>'arqa']);
    $s = DB::table('specialties')->insertGetId(['name'=>'arqs','title'=>'arqs','logo'=>'x.png','slug'=>'arqs']);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return $u;
}

$arqCases = [
    ['user','/doctors','q'], ['user','/jobs','q'], ['user','/specialties','q'],
    ['doctor','/clinic/patients','search'], ['doctor','/clinic/visits','search'],
    ['doctor','/clinic/prescriptions','search'], ['doctor','/clinic/files','search'],
    ['doctor','/clinic/bookings','search'],
    
];

test('arq control string params are not 500', function (string $role, string $path, string $key) {
    $this->actingAs(arqUser($role))->get($path . '?' . $key . '=x')->assertStatus(200);
})->with($arqCases);

test('arq array params are not 500', function (string $role, string $path, string $key) {
    $r = $this->actingAs(arqUser($role))->get($path . '?' . $key . '[]=x');
    expect($r->status())->toBeLessThan(500);
})->with($arqCases);
