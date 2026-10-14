<?php
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
function phaseDDoctor(): array
{
    $user = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $areaId = DB::table('areas')->insertGetId(['name' => 'a1', 'slug' => 'a1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 's1', 'title' => 's1', 'logo' => 'x.png', 'slug' => 's1']);
    $doctor = Doctor::create(['user_id' => $user->id, 'area_id' => $areaId, 'specialty_id' => $specId, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved']);
    return [$user, $doctor];
}
test('doctor can delete own notification', function () {
    [$u, $d] = phaseDDoctor();
    $n = DoctorNotification::create(['doctor_id' => $d->id, 'type' => 'admin', 'title' => 't', 'message' => 'm']);
    $this->actingAs($u)->delete(route('doctor.notifications.destroy', $n->id))->assertRedirect(route('doctor.notifications.index'));
    expect(DoctorNotification::count())->toBe(0);
});
test('notifications.destroy blocks the 61st request and reopens', function () {
    [$u, $d] = phaseDDoctor();
    for ($i = 1; $i <= 60; $i++) { $this->actingAs($u)->delete(route('doctor.notifications.destroy', 999999))->assertStatus(404); }
    $this->actingAs($u)->delete(route('doctor.notifications.destroy', 999999))->assertStatus(429);
    $this->travel(2)->minutes();
    $this->actingAs($u)->delete(route('doctor.notifications.destroy', 999999))->assertStatus(404);
});
test('notifications.destroyAll blocks the 11th, separate from single delete, reopens', function () {
    [$u, $d] = phaseDDoctor();
    for ($i = 1; $i <= 10; $i++) { $this->actingAs($u)->delete(route('doctor.notifications.destroyAll'))->assertStatus(302); }
    $this->actingAs($u)->delete(route('doctor.notifications.destroyAll'))->assertStatus(429);
    $this->actingAs($u)->delete(route('doctor.notifications.destroy', 999999))->assertStatus(404);
    $this->travel(2)->minutes();
    $this->actingAs($u)->delete(route('doctor.notifications.destroyAll'))->assertStatus(302);
});
test('doctor.profile.update blocks the 11th request and reopens after 10 minutes', function () {
    [$u, $d] = phaseDDoctor();
    for ($i = 1; $i <= 10; $i++) { $this->actingAs($u)->put(route('doctor.profile.update'), [])->assertStatus(302); }
    $this->actingAs($u)->put(route('doctor.profile.update'), [])->assertStatus(429);
    $this->travel(11)->minutes();
    $this->actingAs($u)->put(route('doctor.profile.update'), [])->assertStatus(302);
});