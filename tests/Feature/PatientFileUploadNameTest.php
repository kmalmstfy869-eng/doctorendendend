<?php
use App\Models\{Doctor,User,Plan,Subscription,Patient,PatientFile};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB,Storage};
beforeEach(fn () => Storage::fake('medical_files'));
function pnDoctor(string $k): array {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return [$u,$d];
}
test('uploading a file with path chars in its name stores a safe name and downloads fine', function () {
    [$ua,$da] = pnDoctor('A');
    $p = Patient::create(['doctor_id'=>$da->id,'name'=>'P','phone'=>'01011111111']);
    $this->actingAs($ua)->post(route('clinic.patients.files.store', $p->id), ['file'=>UploadedFile::fake()->create('../../evil"x.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
    $f = PatientFile::where('doctor_id',$da->id)->first();
    expect($f)->not->toBeNull();
    expect(str_contains($f->original_name, '/'))->toBeFalse();
    expect(str_contains($f->original_name, '\\'))->toBeFalse();
    $this->actingAs($ua)->get(route('clinic.files.download', $f->id))->assertOk();
});