<?php
use App\Models\{Doctor,User,StorageSubscription,FinanceEntry};
use Illuminate\Support\Facades\DB;
function extAdmin() { return User::factory()->create(['role'=>'admin','email_verified_at'=>now()]); }
function extDoctor(): Doctor {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $n = uniqid();
    $a = DB::table('areas')->insertGetId(['name'=>"a$n",'slug'=>"a$n"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$n",'title'=>"s$n",'logo'=>'x.png','slug'=>"s$n"]);
    return Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
}
function extCfg(): void {
    config(['clinic.extra_storage.unit_gb' => 25, 'clinic.extra_storage.plans' => [
        'monthly' => ['label'=>'شهري','days'=>30,'price'=>100],
        'yearly'  => ['label'=>'سنوي','days'=>365,'price'=>1000],
    ]]);
}
function extSub(Doctor $d, string $period = 'monthly', int $units = 1, float $price = 100): StorageSubscription {
    return StorageSubscription::create(['doctor_id'=>$d->id,'period'=>$period,'units'=>$units,'gb'=>25*$units,'start_date'=>now()->subDay(),'end_date'=>now()->addDays(10),'status'=>'active','locked_price'=>$price]);
}
test('store records income once and replay is rejected', function () {
    extCfg(); $d = extDoctor();
    $pl = ['doctor_id'=>$d->id,'period'=>'monthly','units'=>1,'start_date'=>now()->toDateString(),'amount'=>100];
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.store'), $pl);
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.store'), $pl);
    expect(FinanceEntry::where('category','extra_storage')->count())->toBe(1);
});
test('store rejects negative, huge and back-dated expired input', function () {
    extCfg(); $d = extDoctor();
    foreach ([['amount'=>-1,'start_date'=>now()->toDateString()], ['amount'=>10000001,'start_date'=>now()->toDateString()], ['amount'=>100,'start_date'=>now()->subDays(90)->toDateString()]] as $x) {
        $this->actingAs(extAdmin())->post(route('admin.storage.extra.store'), $x + ['doctor_id'=>$d->id,'period'=>'monthly','units'=>1]);
    }
    expect(FinanceEntry::count())->toBe(0);
    expect(StorageSubscription::count())->toBe(0);
});
test('renew replay does not extend or record income twice', function () {
    extCfg(); $d = extDoctor(); $s = extSub($d);
    $pl = ['amount'=>100,'sub_token'=>$s->fresh()->token];
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.renew', $s->id), $pl);
    $end1 = $s->fresh()->end_date->toDateString();
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.renew', $s->id), $pl);
    expect(FinanceEntry::count())->toBe(1);
    expect($s->fresh()->end_date->toDateString())->toBe($end1);
});
test('change replay does not record income twice', function () {
    extCfg(); $d = extDoctor(); $s = extSub($d);
    $pl = ['period'=>'monthly','units'=>2,'new_price'=>200,'collected'=>100,'sub_token'=>$s->fresh()->token];
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.change', $s->id), $pl);
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.change', $s->id), $pl);
    expect(FinanceEntry::count())->toBeLessThanOrEqual(1);
    expect((int) $s->fresh()->units)->toBe(2);
});
test('renew and change without token change nothing', function () {
    extCfg(); $d = extDoctor(); $s = extSub($d);
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.renew', $s->id), ['amount'=>100]);
    $this->actingAs(extAdmin())->post(route('admin.storage.extra.change', $s->id), ['period'=>'monthly','units'=>2,'new_price'=>200,'collected'=>100]);
    expect(FinanceEntry::count())->toBe(0);
    expect((int) $s->fresh()->units)->toBe(1);
});