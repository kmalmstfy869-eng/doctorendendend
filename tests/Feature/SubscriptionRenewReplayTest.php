<?php
use App\Models\{Doctor,User,Plan,Subscription,FinanceEntry};
use Illuminate\Support\Facades\DB;
function srSetup(): array {
    $admin = User::factory()->create(['role'=>'admin','email_verified_at'=>now()]);
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>'aSR','slug'=>'aSR']);
    $s = DB::table('specialties')->insertGetId(['name'=>'sSR','title'=>'sSR','logo'=>'x.png','slug'=>'sSR']);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::create(['name'=>'Prime','slug'=>'prime-monthly','price'=>500,'description'=>'x','duration'=>30,'features'=>[]]);
    $sub = Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addDays(10),'status'=>'active','price'=>500]);
    return [$admin,$sub,$p];
}
function srToken(Subscription $s): string {
    return $s->plan_id.'|'.$s->start_date->toDateString().'|'.$s->end_date->toDateString().'|'.number_format((float) $s->price, 2, '.', '');
}
test('replaying the same renew request does not extend or record income twice', function () {
    [$admin,$sub,$p] = srSetup();
    $payload = ['plan_id'=>$p->id,'amount'=>500,'sub_token'=>srToken($sub->fresh())];
    $this->actingAs($admin)->post(route('admin.subscriptions.renew', $sub->id), $payload);
    expect(FinanceEntry::count())->toBe(1);
    $end1 = $sub->fresh()->end_date->toDateString();
    $this->actingAs($admin)->post(route('admin.subscriptions.renew', $sub->id), $payload);
    expect(FinanceEntry::count())->toBe(1);
    expect($sub->fresh()->end_date->toDateString())->toBe($end1);
});
test('renew without sub_token is rejected and changes nothing', function () {
    [$admin,$sub,$p] = srSetup();
    $end0 = $sub->fresh()->end_date->toDateString();
    $this->actingAs($admin)->post(route('admin.subscriptions.renew', $sub->id), ['plan_id'=>$p->id,'amount'=>500]);
    expect(FinanceEntry::count())->toBe(0);
    expect($sub->fresh()->end_date->toDateString())->toBe($end0);
});
test('renew form sends sub_token', function () {
    $src = file_get_contents(base_path('resources/views/admin/subscriptions/index.blade.php'));
    expect(substr_count($src, 'name="sub_token"'))->toBeGreaterThanOrEqual(2);
});