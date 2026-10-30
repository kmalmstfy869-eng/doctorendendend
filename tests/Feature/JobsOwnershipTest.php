<?php

use App\Models\Job;
use App\Models\User;

use function Pest\Laravel\actingAs;

function makeJobFor(User $u): Job
{
    return Job::create([
        'user_id' => $u->id,
        'title' => 'Original title',
        'company_name' => 'Co',
        'phone' => '01012345678',
        'whatsapp' => '01012345678',
        'category' => 'cat',
        'qualification' => 'q',
        'job_type' => 'دوام كامل',
        'experience' => 'أقل من سنة',
        'description' => 'desc',
        'vacancies' => 1,
        'application_deadline' => now()->addMonth()->toDateString(),
        'status' => 'approved',
    ]);
}

function plainUser(): User
{
    return User::factory()->create(['role' => 'user']);
}

it('blocks another user from deleting someone elses job', function () {
    $a = plainUser();
    $b = plainUser();
    $job = makeJobFor($a);

    actingAs($b)->delete(route('jobs.destroy', $job->id))->assertSessionHas('error');

    expect(Job::find($job->id))->not->toBeNull();
});

it('blocks another user from updating someone elses job', function () {
    $a = plainUser();
    $b = plainUser();
    $job = makeJobFor($a);

    actingAs($b)->put(route('jobs.update', $job->id), ['title' => 'Hacked'])->assertRedirect();

    expect($job->fresh()->title)->toBe('Original title');
});

it('blocks another user from opening the edit page of someone elses job', function () {
    $a = plainUser();
    $b = plainUser();
    $job = makeJobFor($a);

    actingAs($b)->get(route('jobs.edit', $job->id))->assertNotFound();
});

it('lets the owner delete their own job', function () {
    $a = plainUser();
    $job = makeJobFor($a);

    actingAs($a)->delete(route('jobs.destroy', $job->id))->assertRedirect();

    expect(Job::find($job->id))->toBeNull();
});

it('does not let the owner change user_id or self-approve on update', function () {
    $a = plainUser();
    $b = plainUser();
    $job = makeJobFor($a);

    actingAs($a)->put(route('jobs.update', $job->id), [
        'title' => 'Edited',
        'company_name' => 'Co',
        'phone' => '01012345678',
        'whatsapp' => '01012345678',
        'category' => 'cat',
        'qualification' => 'q',
        'job_type' => 'دوام كامل',
        'experience' => 'أقل من سنة',
        'description' => 'a long enough job description text',
        'vacancies' => 1,
        'application_deadline' => now()->addMonth()->toDateString(),
        'location' => 'Cairo',
        'user_id' => $b->id,
        'status' => 'approved',
    ]);
    $fresh = $job->fresh();
    expect($fresh->user_id)->toBe($a->id);
    expect($fresh->status)->toBe('pending');
});


it('hides non-approved or expired jobs from other users', function () {
    $owner = plainUser();
    $viewer = plainUser();

    foreach (['pending', 'rejected'] as $st) {
        $job = makeJobFor($owner);
        $job->update(['status' => $st]);
        actingAs($viewer)->get(route('jobs.show', $job->id))->assertNotFound();
    }

    $expired = makeJobFor($owner);
    $expired->update(['application_deadline' => now()->subMonth()->toDateString()]);
    actingAs($viewer)->get(route('jobs.show', $expired->id))->assertNotFound();
});

it('shows an approved active job to other users', function () {
    $owner = plainUser();
    $viewer = plainUser();
    $job = makeJobFor($owner);

    actingAs($viewer)->get(route('jobs.show', $job->id))->assertOk();
});

it('lets the owner see their own pending job', function () {
    $owner = plainUser();
    $job = makeJobFor($owner);
    $job->update(['status' => 'pending']);

    actingAs($owner)->get(route('jobs.show', $job->id))->assertOk();
});

function jobPayload(): array
{
    return [
        'title' => 'New job',
        'location' => 'Cairo',
        'company_name' => 'Co',
        'category' => 'cat',
        'qualification' => 'q',
        'job_type' => 'دوام كامل',
        'experience' => 'أقل من سنة',
        'description' => 'a long enough job description text',
        'vacancies' => 1,
        'application_deadline' => now()->addMonth()->toDateString(),
        'phone' => '01012345678',
        'whatsapp' => '01012345678',
    ];
}

it('blocks an unverified user from posting a job', function () {
    $u = User::factory()->unverified()->create(['role' => 'user']);

    actingAs($u)->post(route('job.store'), jobPayload());

    expect(Job::count())->toBe(0);
});

it('lets a verified user post a job as pending', function () {
    $u = plainUser();

    actingAs($u)->post(route('job.store'), jobPayload());

    expect(Job::count())->toBe(1);
    expect(Job::first()->status)->toBe('pending');
});

it('forbids an unverified user at the FormRequest layer even if loginverified is bypassed', function () {
    $u = User::factory()->unverified()->create(['role' => 'user']);

    actingAs($u)->withoutMiddleware(\App\Http\Middleware\RequireVerifiedEmail::class)->post(route('job.store'), jobPayload())->assertForbidden();

    expect(Job::count())->toBe(0);
});

it('redirects an unverified user to the verification notice when posting a job', function () {
    $u = User::factory()->unverified()->create(['role' => 'user']);

    actingAs($u)->post(route('job.store'), jobPayload())->assertRedirect(route('verification.notice'));

    expect(Job::count())->toBe(0);
});

it('redirects an unverified user away from the job create form', function () {
    $u = User::factory()->unverified()->create(['role' => 'user']);

    actingAs($u)->get(route('jobs.create'))->assertRedirect(route('verification.notice'));
});

it('lets a verified user open the job create form', function () {
    actingAs(plainUser())->get(route('jobs.create'))->assertOk();
});

it('does not show the job create form to a guest', function () {
    $this->get(route('jobs.create'))->assertRedirect();
});