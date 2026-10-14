<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('deleting a doctor user removes profile and clinic images from public disk', function () {
    Storage::fake('public');
    Storage::disk('public')->put('image_doctors/a.jpg', 'x');
    Storage::disk('public')->put('clinic_images/b.jpg', 'x');
    Storage::disk('public')->put('clinic_images/c.jpg', 'x');
    Storage::disk('public')->put('clinic_images/keep.jpg', 'x');

    DB::table('areas')->insert(['id' => 1, 'name' => 'a', 'slug' => 'a', 'created_at' => now(), 'updated_at' => now()]);
    $spec = ['id' => 1];
    foreach (Schema::getColumns('specialties') as $col) {
        if (in_array($col['name'], ['id', 'created_at', 'updated_at'])) { continue; }
        if (! $col['nullable'] && $col['default'] === null) { $spec[$col['name']] = str_contains($col['type'], 'int') || str_contains($col['type'], 'bool') ? 1 : 's'; }
    }
    DB::table('specialties')->insert($spec + ['created_at' => now(), 'updated_at' => now()]);

    $user = User::factory()->create(['role' => 'doctor']);
    $doctor = Doctor::create([
        'user_id' => $user->id, 'area_id' => 1, 'specialty_id' => 1,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved',
        'doctor_image' => 'image_doctors/a.jpg',
        'clinic_images' => ['clinic_images/b.jpg', 'clinic_images/c.jpg'],
    ]);

    $user->delete();

    Storage::disk('public')->assertMissing('image_doctors/a.jpg');
    Storage::disk('public')->assertMissing('clinic_images/b.jpg');
    Storage::disk('public')->assertMissing('clinic_images/c.jpg');
    Storage::disk('public')->assertExists('clinic_images/keep.jpg');
});