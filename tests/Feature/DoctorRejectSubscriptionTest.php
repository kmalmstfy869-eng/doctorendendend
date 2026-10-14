<?php
use App\Models\{Doctor,User,Plan,Subscription};
use Illuminate\Support\Facades\DB;
function dsbAdmin(): User { return User::factory()->create(['role'=>'admin','email_verified_at'=>now()]); }
function dsbDoctor(bool $withSub): Doctor {
    $k = uniqid();
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'5','consultation_price'=>100,'status'=>'approved']);
    if ($withSub) {
        $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
        Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    }
    return $d;
}
test('dsb control: reject sets doctor status to rejected', function () {
    $d = dsbDoctor(true);
    $this->actingAs(dsbAdmin())->delete(route('admin.doctor.destroy', $d->id));
    expect($d->fresh()->status)->toBe('rejected');
});
test('dsb reject expires the subscription in the database', function () {
    $d = dsbDoctor(true);
    $this->actingAs(dsbAdmin())->delete(route('admin.doctor.destroy', $d->id));
    expect(DB::table('subscriptions')->where('doctor_id', $d->id)->value('status'))->toBe('expired');
});
test('dsb reject of a doctor without subscription does not crash', function () {
    $d = dsbDoctor(false);
    $this->actingAs(dsbAdmin())->delete(route('admin.doctor.destroy', $d->id))->assertRedirect();
    expect($d->fresh()->status)->toBe('rejected');
});