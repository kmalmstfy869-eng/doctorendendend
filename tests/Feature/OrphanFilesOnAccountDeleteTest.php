<?php
use App\Models\{Doctor,User,Patient,PatientFile};
use Illuminate\Support\Facades\{DB,Storage};
function orphanSetup(): array {
    Storage::fake('medical_files');
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>'oa','slug'=>'oa']);
    $s = DB::table('specialties')->insertGetId(['name'=>'os','title'=>'os','logo'=>'x.png','slug'=>'os']);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Patient::create(['doctor_id'=>$d->id,'name'=>'P','phone'=>'01011111111']);
    $path = "doctors/{$d->id}/patients/{$p->id}/orphan-test.pdf";
    Storage::disk('medical_files')->put($path, 'x');
    $f = PatientFile::create(['doctor_id'=>$d->id,'patient_id'=>$p->id,'original_name'=>'a.pdf','stored_path'=>$path,'mime_type'=>'application/pdf','size'=>1]);
    return [$u,$d,$p,$f,$path];
}
test('control: deleting one patient removes its file from disk', function () {
    [$u,$d,$p,$f,$path] = orphanSetup();
    $p->delete();
    expect(PatientFile::count())->toBe(0);
    expect(Storage::disk('medical_files')->exists($path))->toBeFalse();
});
test('deleting a doctor user removes patient files from disk', function () {
    [$u,$d,$p,$f,$path] = orphanSetup();
    $u->delete();
    expect(PatientFile::count())->toBe(0);
    expect(Storage::disk('medical_files')->exists($path))->toBeFalse();
});