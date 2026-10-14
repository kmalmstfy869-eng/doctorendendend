<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

test('unverified doctor gets verification email once per window across logins', function () {
    Notification::fake();

    $user = User::factory()->create(['role' => 'doctor', 'email_verified_at' => null]);
    $areaId = DB::table('areas')->insertGetId(['name' => 'a1', 'slug' => 'a1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 's1', 'title' => 's1', 'logo' => 'x.png', 'slug' => 's1']);

    Doctor::create([
        'user_id' => $user->id,
        'area_id' => $areaId,
        'specialty_id' => $specId,
        'phone' => '01000000000',
        'experience' => '10',
        'consultation_price' => 100,
        'status' => 'approved',
    ]);

    for ($i = 0; $i < 3; $i++) {
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('verification.notice'));
        $this->post('/logout');
    }

    Notification::assertSentToTimes($user, VerifyEmail::class, 1);
});