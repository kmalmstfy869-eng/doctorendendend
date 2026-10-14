<?php
use App\Models\{Doctor,User,Plan,Subscription,Patient,PatientFile};
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;
beforeEach(fn () => Storage::fake('medical_files'));
function pfDoctor(string $k): array {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return [$u,$d];
}
function pfFile(Doctor $d): PatientFile {
    $p = Patient::create(['doctor_id'=>$d->id,'name'=>'P','phone'=>'01011111111']);
    $path = "doctors/{$d->id}/patients/{$p->id}/".Str::uuid().'.pdf';
    Storage::disk('medical_files')->put($path, '%PDF-1.4 test');
    return PatientFile::create(['doctor_id'=>$d->id,'patient_id'=>$p->id,'original_name'=>'r.pdf','stored_path'=>$path,'mime_type'=>'application/pdf','size'=>13]);
}
test('doctor B cannot view, download or delete doctor A file', function () {
    [$ua,$da] = pfDoctor('A'); [$ub] = pfDoctor('B'); $f = pfFile($da);
    $this->actingAs($ub)->get(route('clinic.files.view', $f->id))->assertNotFound();
    $this->actingAs($ub)->get(route('clinic.files.download', $f->id))->assertNotFound();
    $this->actingAs($ub)->delete(route('clinic.files.destroy', $f->id))->assertNotFound();
    expect(PatientFile::find($f->id))->not->toBeNull();
    Storage::disk('medical_files')->assertExists($f->stored_path);
});
test('owner can view, download and delete own file (positive control)', function () {
    [$ua,$da] = pfDoctor('A'); $f = pfFile($da);
    $this->actingAs($ua)->get(route('clinic.files.view', $f->id))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->actingAs($ua)->get(route('clinic.files.download', $f->id))->assertOk();
    $this->actingAs($ua)->delete(route('clinic.files.destroy', $f->id));
    expect(PatientFile::find($f->id))->toBeNull();
    Storage::disk('medical_files')->assertMissing($f->stored_path);
});
test('guest cannot access patient files', function () {
    [$ua,$da] = pfDoctor('A'); $f = pfFile($da);
    $this->get(route('clinic.files.view', $f->id))->assertRedirect();
    $this->delete(route('clinic.files.destroy', $f->id))->assertRedirect();
    expect(PatientFile::find($f->id))->not->toBeNull();
});