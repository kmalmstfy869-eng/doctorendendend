<?php
use App\Models\{Doctor,User,Plan,Subscription,FinanceEntry};
use Illuminate\Support\Facades\DB;
function finAdmin() { return User::factory()->create(['role'=>'admin','email_verified_at'=>now()]); }
function finDoctor(): Doctor {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $n = uniqid();
    $a = DB::table('areas')->insertGetId(['name'=>"a$n",'slug'=>"a$n"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$n",'title'=>"s$n",'logo'=>'x.png','slug'=>"s$n"]);
    return Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
}
function finPlan($name, $slug, $price) {
    return Plan::create(['name'=>$name,'slug'=>$slug,'price'=>$price,'description'=>'x','duration'=>30,'features'=>[]]);
}
function finSub($d, $p, $price) {
    return Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addDays(10),'status'=>'active','price'=>$price]);
}
function finToken(Subscription $s): string {
    return $s->plan_id.'|'.$s->start_date->toDateString().'|'.$s->end_date->toDateString().'|'.number_format((float) $s->price, 2, '.', '');
}
test('store records income once and replay is rejected', function () {
    $d = finDoctor(); $p = finPlan('Prime','prime-monthly',500);
    $pl = ['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay()->toDateString(),'amount'=>500];
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.store'), $pl);
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.store'), $pl);
    expect(FinanceEntry::count())->toBe(1);
});
test('store rejects negative and huge amounts', function () {
    $d = finDoctor(); $p = finPlan('Prime','prime-monthly',500);
    foreach ([-5, 1000001] as $amt) {
        $this->actingAs(finAdmin())->post(route('admin.subscriptions.store'), ['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->toDateString(),'amount'=>$amt]);
    }
    expect(FinanceEntry::count())->toBe(0);
    expect(Subscription::count())->toBe(0);
});
test('change refuses same plan, same tier and lower tier', function () {
    $d = finDoctor(); $pro = finPlan('Professional','professional-monthly',1000);
    $pro2 = finPlan('Professional Yearly','professional-yearly',9000); $prime = finPlan('Prime','prime-monthly',500);
    $sub = finSub($d, $pro, 1000);
    foreach ([$pro, $pro2, $prime] as $target) {
        $this->actingAs(finAdmin())->post(route('admin.subscriptions.change', $sub->id), ['plan_id'=>$target->id,'sub_token'=>finToken($sub->fresh())]);
    }
    expect(FinanceEntry::count())->toBe(0);
    expect($sub->fresh()->plan_id)->toEqual($pro->id);
});
test('change upgrade records income once and replay is rejected', function () {
    $d = finDoctor(); $prime = finPlan('Prime','prime-monthly',500); $pro = finPlan('Professional','professional-monthly',1000);
    $sub = finSub($d, $prime, 500);
    $pl = ['plan_id'=>$pro->id,'sub_token'=>finToken($sub->fresh())];
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.change', $sub->id), $pl);
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.change', $sub->id), $pl);
    expect(FinanceEntry::count())->toBe(1);
    expect($sub->fresh()->plan_id)->toEqual($pro->id);
});
test('PROBE: back-dated store replay does not record income twice', function () {
    $d = finDoctor(); $p = finPlan('Prime','prime-monthly',500);
    $pl = ['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDays(60)->toDateString(),'amount'=>500];
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.store'), $pl);
    $this->actingAs(finAdmin())->post(route('admin.subscriptions.store'), $pl);
    expect(FinanceEntry::count())->toBe(1);
});