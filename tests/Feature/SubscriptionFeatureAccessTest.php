<?php
use App\Models\{Doctor,User,Plan,Subscription};
use Illuminate\Support\Facades\{DB,Gate};
function sfDoctor(string $k, string $slug, string $name, array $sub): array {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>$slug],['name'=>$name,'price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(array_merge(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100], $sub));
    return [$u,$d->fresh()];
}
test('hasFeature respects plan tier', function (string $slug, string $name, bool $booking, bool $clinic) {
    [$u,$d] = sfDoctor($slug, $slug, $name, []);
    expect($d->hasFeature('booking'))->toBe($booking);
    expect($d->hasFeature('clinic_system'))->toBe($clinic);
    expect(Gate::forUser($u)->allows('use-booking-feature'))->toBe($booking);
    expect(Gate::forUser($u)->allows('use-clinic-system'))->toBe($clinic);
})->with([
    ['free','Free',false,false],
    ['prime-monthly','Prime',false,false],
    ['professional-monthly','Professional',true,false],
    ['clinic-system','Clinic System',true,true],
]);
test('expired, future or inactive subscription grants nothing', function (array $sub) {
    [$u,$d] = sfDoctor('x', 'clinic-system', 'Clinic System', $sub);
    expect($d->hasFeature('booking'))->toBeFalse();
    expect($d->hasFeature('clinic_system'))->toBeFalse();
    expect(Gate::forUser($u)->allows('use-clinic-system'))->toBeFalse();
})->with([
    'expired' => [['end_date'=>now()->subDay()]],
    'future'  => [['start_date'=>now()->addDays(2),'end_date'=>now()->addMonth()]],
    'inactive'=> [['status'=>'expired']],
]);
test('professional doctor is blocked from clinic-system routes', function () {
    [$u,$d] = sfDoctor('p', 'professional-monthly', 'Professional', []);
    $this->actingAs($u)->get(route('clinic.files.index'))->assertRedirect();
    $this->actingAs($u)->get(route('clinic.files.index'))->assertStatus(302);
    expect(\App\Models\PatientFile::count())->toBe(0);
});
test('clinic system doctor reaches clinic-system routes', function () {
    [$u,$d] = sfDoctor('c', 'clinic-system', 'Clinic System', []);
    $this->actingAs($u)->get(route('clinic.files.index'))->assertOk();
});