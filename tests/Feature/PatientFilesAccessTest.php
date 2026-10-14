<?php
use App\Models\{Doctor,User,Plan,Subscription,Patient,PatientFile};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;
beforeEach(fn () => Storage::fake('medical_files'));
function paDoctor(string $k): array {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return [$u,$d];
}
function paFile(Doctor $d, string $name = 'r.pdf'): PatientFile {
    $p = Patient::create(['doctor_id'=>$d->id,'name'=>'P','phone'=>'01011111111']);
    $path = "doctors/{$d->id}/patients/{$p->id}/".Str::uuid().'.pdf';
    Storage::disk('medical_files')->put($path, '%PDF-1.4 test');
    return PatientFile::create(['doctor_id'=>$d->id,'patient_id'=>$p->id,'original_name'=>$name,'stored_path'=>$path,'mime_type'=>'application/pdf','size'=>13]);
}
function paAssistant(Doctor $d): User {
    $u = User::factory()->create(['role'=>'assistant','email_verified_at'=>now()]);
    DB::table('doctor_assistants')->insert(['doctor_id'=>$d->id,'user_id'=>$u->id,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()]);
    return $u;
}
test('assistant cannot view, download, delete or upload patient files', function () {
    [$ua,$da] = paDoctor('A'); $as = paAssistant($da); $f = paFile($da);
    foreach ([
        $this->actingAs($as)->get(route('clinic.files.view', $f->id)),
        $this->actingAs($as)->get(route('clinic.files.download', $f->id)),
        $this->actingAs($as)->delete(route('clinic.files.destroy', $f->id)),
        $this->actingAs($as)->post(route('clinic.patients.files.store', $f->patient_id), ['file'=>UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]),
    ] as $r) { expect($r->status())->not->toBe(200); }
    expect(PatientFile::find($f->id))->not->toBeNull();
    expect(PatientFile::where('doctor_id',$da->id)->count())->toBe(1);
    Storage::disk('medical_files')->assertExists($f->stored_path);
});
test('owner can upload to own patient (positive control)', function () {
    [$ua,$da] = paDoctor('A'); $f = paFile($da);
    $this->actingAs($ua)->post(route('clinic.patients.files.store', $f->patient_id), ['file'=>UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
    expect(PatientFile::where('doctor_id',$da->id)->count())->toBe(2);
});
test('doctor B cannot upload to doctor A patient', function () {
    [$ua,$da] = paDoctor('A'); [$ub,$db] = paDoctor('B'); $f = paFile($da);
    $this->actingAs($ub)->post(route('clinic.patients.files.store', $f->patient_id), ['file'=>UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertNotFound();
    $this->actingAs($ub)->post(route('clinic.files.store'), ['patient_id'=>$f->patient_id,'file'=>UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertSessionHasErrors('patient_id', null, 'patient_file');
    expect(PatientFile::where('patient_id',$f->patient_id)->count())->toBe(1);
    expect(PatientFile::where('doctor_id',$db->id)->count())->toBe(0);
});
test('original filename cannot inject path or headers in Content-Disposition', function () {
    [$ua,$da] = paDoctor('A'); $f = paFile($da, '../../evil"x.pdf');
    $h = $this->actingAs($ua)->get(route('clinic.files.download', $f->id))->assertOk()->headers->get('Content-Disposition');
    expect($h)->not->toContain('../');
    expect($h)->not->toContain("\n");
});