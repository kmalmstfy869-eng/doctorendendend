<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

function adiMake(): array
{
    $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    $u = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $area = DB::table('areas')->insertGetId(['name' => 'A', 'slug' => 'a']);
    $spec = DB::table('specialties')->insertGetId(['name' => 'S', 'title' => 'S', 'logo' => 'l.png', 'slug' => 's']);
    $d = Doctor::create(['user_id' => $u->id, 'area_id' => $area, 'specialty_id' => $spec, 'phone' => '01012345678', 'experience' => 5, 'consultation_price' => 100, 'status' => 'approved']);
    return [$admin, $d];
}

function adiPayload(Doctor $d, array $extra = []): array
{
    return array_merge([
        'name' => 'Dr Test', 'specialty_id' => $d->specialty_id, 'area_id' => $d->area_id,
        'phone' => '01012345678', 'whatsapp' => '01012345678', 'experience' => 5,
        'consultation_price' => 100, 'bio' => 'bio', 'clinic_name' => 'c',
        'address' => 'addr', 'working_hours' => '9-5',
    ], $extra);
}

function adiTxt(int $n): array
{
    $f = [];
    for ($i = 0; $i < $n; $i++) { $f[] = UploadedFile::fake()->create("c$i.txt", 1, 'text/plain'); }
    return $f;
}

test('adi update rejects more than 3 clinic images', function () {
    [$admin, $d] = adiMake();
    $this->actingAs($admin)->put(route('admin.doctor.update', $d), adiPayload($d, ['clinic_images' => adiTxt(4)]))
        ->assertSessionHasErrors('clinic_images');
});

test('adi update rejects non image clinic file', function () {
    [$admin, $d] = adiMake();
    $this->actingAs($admin)->put(route('admin.doctor.update', $d), adiPayload($d, ['clinic_images' => adiTxt(1)]))
        ->assertSessionHasErrors('clinic_images.0');
});

test('adi update total clinic images with existing cannot exceed 3', function () {
    [$admin, $d] = adiMake();
    $d->update(['clinic_images' => ['clinic_images/a.webp', 'clinic_images/b.webp']]);
    $this->actingAs($admin)->put(route('admin.doctor.update', $d), adiPayload($d, ['clinic_images' => adiTxt(2)]))
        ->assertSessionHasErrors('clinic_images');
});

test('adi update cannot delete files outside the doctor clinic images', function () {
    Storage::fake('public');
    Storage::disk('public')->put('image_doctors/victim.webp', 'x');
    [$admin, $d] = adiMake();
    $d->update(['clinic_images' => ['clinic_images/own.webp']]);
    $this->actingAs($admin)->put(route('admin.doctor.update', $d), adiPayload($d, ['delete_clinic_images' => ['image_doctors/victim.webp']]))
        ->assertSessionHasErrors('delete_clinic_images.0');
    Storage::disk('public')->assertExists('image_doctors/victim.webp');
});

test('adi update without images still passes validation', function () {
    [$admin, $d] = adiMake();
    $this->actingAs($admin)->put(route('admin.doctor.update', $d), adiPayload($d))->assertSessionHasNoErrors();
});