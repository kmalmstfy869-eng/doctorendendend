<?php

use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

it('removes written images when admin doctor creation fails', function () {
    $base = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'orphan_create_' . uniqid();
    $pub = $base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public';
    mkdir($pub . DIRECTORY_SEPARATOR . 'image_doctors', 0777, true);
    mkdir($pub . DIRECTORY_SEPARATOR . 'clinic_images', 0777, true);
    app()->useStoragePath($base);
    config(['filesystems.disks.public.root' => $base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public']);
    \Illuminate\Support\Facades\Storage::forgetDisk('public');

    try {
        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $areaId = DB::table('areas')->insertGetId(['name' => 'o1', 'slug' => 'o1']);
        $specId = DB::table('specialties')->insertGetId(['name' => 'o1', 'title' => 'o1', 'logo' => 'x.png', 'slug' => 'o1']);
        $free = Plan::create(['name' => 'Free', 'slug' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);

        $response = $this->actingAs($admin)->post(route('admin.doctor.store'), [
            'name' => 'Dr Orphan', 'email' => 'orphan@example.com',
            'password' => 'Password123', 'password_confirmation' => 'Password123',
            'specialty_id' => $specId, 'area_id' => $areaId,
            'phone' => '01012345678', 'whatsapp' => '01012345678',
            'experience' => 5, 'consultation_price' => 100, 'bio' => 'x',
            'clinic_name' => 'c', 'address' => 'a', 'working_hours' => 'w',
            'plan_id' => $free->id, 'start_date' => now()->toDateString(), 'price' => 0,
            'doctor_image' => UploadedFile::fake()->image('d.jpg', 100, 100),
            'clinic_images' => [UploadedFile::fake()->image('c1.jpg', 100, 100)],
        ]);

        $response->assertSessionHas('error');
        expect(User::where('email', 'orphan@example.com')->exists())->toBeFalse();

        $left = array_merge(glob($pub . '/image_doctors/*') ?: [], glob($pub . '/clinic_images/*') ?: []);
        expect($left)->toHaveCount(0);
    } finally {
        File::deleteDirectory($base);
    }
});