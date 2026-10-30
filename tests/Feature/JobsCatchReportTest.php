<?php
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Exceptions;
function catchPayload(): array
{
    return ['title' => 'T', 'company_name' => 'Co', 'phone' => '01012345678', 'whatsapp' => '01012345678', 'category' => 'cat', 'location' => 'Cairo', 'qualification' => 'q', 'job_type' => 'دوام كامل', 'experience' => 'أقل من سنة', 'description' => 'a long enough job description text', 'vacancies' => 1, 'application_deadline' => now()->addMonth()->toDateString()];
}
function catchJob(User $u): Job
{
    return Job::create(array_merge(catchPayload(), ['user_id' => $u->id, 'status' => 'approved']));
}
test('jobs.store reports the swallowed exception', function () {
    Exceptions::fake();
    $u = User::factory()->create(['role' => 'user']);
    Job::creating(fn () => throw new RuntimeException('boom-store'));
    $this->actingAs($u)->post(route('job.store'), catchPayload())->assertSessionHas('error');
    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'boom-store');
});
test('jobs.update reports the swallowed exception', function () {
    Exceptions::fake();
    $u = User::factory()->create(['role' => 'user']);
    $job = catchJob($u);
    Job::updating(fn () => throw new RuntimeException('boom-update'));
    $this->actingAs($u)->put(route('jobs.update', $job->id), catchPayload())->assertSessionHas('error');
    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'boom-update');
});
test('jobs.destroy reports the swallowed exception', function () {
    Exceptions::fake();
    $u = User::factory()->create(['role' => 'user']);
    $job = catchJob($u);
    Job::deleting(fn () => throw new RuntimeException('boom-destroy'));
    $this->actingAs($u)->delete(route('jobs.destroy', $job->id))->assertSessionHas('error');
    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'boom-destroy');
});