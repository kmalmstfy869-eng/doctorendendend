<?php
use App\Models\{Doctor,User,Plan,Subscription,Patient,Visit,Prescription,Payment,PatientNote,ClinicSchedule,BlockedSlot};
use Illuminate\Support\Facades\DB;
function idorDoctor(string $k): array {
    $u = User::factory()->create(['role'=>'doctor','email_verified_at'=>now()]);
    $a = DB::table('areas')->insertGetId(['name'=>"a$k",'slug'=>"a$k"]);
    $s = DB::table('specialties')->insertGetId(['name'=>"s$k",'title'=>"s$k",'logo'=>'x.png','slug'=>"s$k"]);
    $d = Doctor::create(['user_id'=>$u->id,'area_id'=>$a,'specialty_id'=>$s,'phone'=>'01000000000','experience'=>'10','consultation_price'=>100,'status'=>'approved']);
    $p = Plan::firstOrCreate(['slug'=>'clinic-system'],['name'=>'Clinic System','price'=>100,'description'=>'x','duration'=>30,'features'=>[]]);
    Subscription::create(['doctor_id'=>$d->id,'plan_id'=>$p->id,'start_date'=>now()->subDay(),'end_date'=>now()->addMonth(),'status'=>'active','price'=>100]);
    return [$u,$d];
}
function idorVictim(Doctor $d): array {
    $x = ['doctor_id'=>$d->id]; $day = now()->toDateString();
    $p = Patient::create($x + ['name'=>'Victim','phone'=>'01011111111']);
    $y = $x + ['patient_id'=>$p->id];
    return [
        'patient'=>$p,
        'visit'=>Visit::create($y + ['visit_date'=>$day]),
        'rx'=>Prescription::create($y + ['prescription_date'=>$day,'medications'=>[['name'=>'x']]]),
        'pay'=>Payment::create($y + ['type'=>'income','title'=>'t','amount'=>10,'paid_at'=>$day]),
        'note'=>PatientNote::create($y + ['note'=>'n']),
        'sch'=>ClinicSchedule::create($x + ['day_of_week'=>1,'start_time'=>'09:00','end_time'=>'17:00','slot_duration'=>30,'is_active'=>true]),
        'slot'=>BlockedSlot::create($x + ['date'=>now()->addDay()->toDateString(),'start_time'=>'10:00']),
    ];
}
test('owner can delete own payment (setup sanity)', function () {
    [$ua,$da] = idorDoctor('A'); $v = idorVictim($da);
    $this->actingAs($ua)->delete(route('clinic.payments.destroy', $v['pay']->id));
    expect(Payment::find($v['pay']->id))->toBeNull();
});
test('doctor B cannot delete doctor A data', function (string $key, string $route, string $model) {
    [$ua,$da] = idorDoctor('A'); [$ub] = idorDoctor('B'); $v = idorVictim($da);
    $this->actingAs($ub)->delete(route($route, $v[$key]->id));
    expect($model::find($v[$key]->id))->not->toBeNull();
})->with([
    ['patient','clinic.patient.destroy',Patient::class], ['visit','clinic.visit.destroy',Visit::class],
    ['rx','clinic.prescriptions.destroy',Prescription::class], ['pay','clinic.payments.destroy',Payment::class],
    ['note','clinic.patient.notes.destroy',PatientNote::class], ['sch','clinic.schedules.destroy',ClinicSchedule::class],
    ['slot','clinic.slots.open',BlockedSlot::class],
]);
test('doctor B cannot update doctor A data', function () {
    [$ua,$da] = idorDoctor('A'); [$ub] = idorDoctor('B'); $v = idorVictim($da);
    $this->actingAs($ub)->put(route('clinic.prescriptions.update', $v['rx']->id), ['notes'=>'Hacked'])->assertStatus(403);
    $this->actingAs($ub)->put(route('clinic.schedules.update', $v['sch']->id), ['start_time'=>'08:00','end_time'=>'12:00','slot_duration'=>20])->assertStatus(404);
    $this->actingAs($ub)->put(route('clinic.patients.update', $v['patient']->id), ['name'=>'Hacked','phone'=>'01022222222']);
    $this->actingAs($ub)->put(route('clinic.visits.update', $v['visit']->id), ['complaint'=>'Hacked']);
    expect($v['rx']->fresh()->notes)->toBeNull();
    expect($v['sch']->fresh()->slot_duration)->toBe(30);
    expect($v['patient']->fresh()->name)->toBe('Victim');
    expect($v['visit']->fresh()->complaint)->toBeNull();
});

test('owner can delete own data (positive control)', function (string $key, string $route, string $model) {
    [$ua,$da] = idorDoctor('A'); $v = idorVictim($da);
    $this->actingAs($ua)->delete(route($route, $v[$key]->id));
    expect($model::find($v[$key]->id))->toBeNull();
})->with([
    ['patient','clinic.patient.destroy',Patient::class], ['visit','clinic.visit.destroy',Visit::class],
    ['rx','clinic.prescriptions.destroy',Prescription::class], ['note','clinic.patient.notes.destroy',PatientNote::class],
    ['sch','clinic.schedules.destroy',ClinicSchedule::class], ['slot','clinic.slots.open',BlockedSlot::class],
]);
test('owner can update own patient', function () {
    [$ua,$da] = idorDoctor('A'); $v = idorVictim($da);
    $this->actingAs($ua)->put(route('clinic.patients.update', $v['patient']->id), ['name'=>'Changed','phone'=>'01022222222'])->assertSessionHasNoErrors();
    expect($v['patient']->fresh()->name)->toBe('Changed');
});
test('owner can update own visit', function () {
    [$ua,$da] = idorDoctor('A'); $v = idorVictim($da);
    $this->actingAs($ua)->put(route('clinic.visits.update', $v['visit']->id), ['_patient_mode'=>'registered','patient_id'=>$v['patient']->id,'visit_date'=>now()->toDateString(),'complaint'=>'Changed'])->assertSessionHasNoErrors();
    expect($v['visit']->fresh()->complaint)->toBe('Changed');
});

test('doctor B cannot update A visit with valid payload (B cannot update A visit with valid payload)', function () {
    [$ua,$da] = idorDoctor('A'); [$ub,$db] = idorDoctor('B'); $v = idorVictim($da);
    $bp = Patient::create(['doctor_id'=>$db->id,'name'=>'BPatient','phone'=>'01033333333']);
    $this->actingAs($ub)->put(route('clinic.visits.update', $v['visit']->id), ['_patient_mode'=>'registered','patient_id'=>$bp->id,'visit_date'=>now()->toDateString(),'complaint'=>'Hacked'])->assertSessionHasNoErrors();
    expect($v['visit']->fresh()->complaint)->toBeNull();
});

function idorBooking(Doctor $d): \App\Models\Booking {
    return \App\Models\Booking::create(['doctor_id'=>$d->id,'patient_name'=>'BK','booking_type'=>'clinic','appointment_date'=>now()->toDateString(),'status'=>'confirmed']);
}
test('doctor B cannot touch A booking', function (string $method, string $route, array $data) {
    [$ua,$da] = idorDoctor('A'); [$ub] = idorDoctor('B'); $bk = idorBooking($da);
    $this->actingAs($ub)->call($method, route($route, $bk->id), $data)->assertStatus(403);
    $fresh = \App\Models\Booking::find($bk->id);
    expect($fresh)->not->toBeNull();
    expect($fresh->status)->toBe('confirmed');
    expect($fresh->service)->toBeNull();
    expect($fresh->price)->toBeNull();
})->with([
    ['PATCH','clinic.bookings.arrive',[]], ['POST','clinic.bookings.call',[]], ['PATCH','clinic.bookings.start',[]],
    ['PATCH','clinic.bookings.finish',[]], ['PATCH','clinic.bookings.no-show',[]], ['PATCH','clinic.bookings.cancel',[]],
    ['PATCH','clinic.bookings.update-service',['service'=>'Hacked']], ['PATCH','clinic.bookings.payment',['price'=>100,'paid'=>50]],
    ['DELETE','clinic.bookings.destroy',[]],
]);
test('owner can cancel and delete own booking (positive control)', function () {
    [$ua,$da] = idorDoctor('A'); $bk = idorBooking($da); $bk2 = idorBooking($da);
    $this->actingAs($ua)->patch(route('clinic.bookings.cancel', $bk->id));
    expect($bk->fresh()->status)->toBe('cancelled');
    $this->actingAs($ua)->delete(route('clinic.bookings.destroy', $bk2->id));
    expect(\App\Models\Booking::find($bk2->id))->toBeNull();
});
test('owner can update own booking service and payment (positive control)', function () {
    [$ua,$da] = idorDoctor('A'); $bk = idorBooking($da);
    $this->actingAs($ua)->patch(route('clinic.bookings.update-service', $bk->id), ['service'=>'Checkup']);
    $this->actingAs($ua)->patch(route('clinic.bookings.payment', $bk->id), ['price'=>100,'paid'=>50]);
    $f = $bk->fresh();
    expect($f->service)->toBe('Checkup');
    expect((float) $f->paid)->toBe(50.0);
});

test('owner can open own slot late in the day (time-independent)', function () {
    \Illuminate\Support\Carbon::setTestNow(now()->setTime(20, 0));
    try {
        [$ua,$da] = idorDoctor('A'); $v = idorVictim($da);
        $this->actingAs($ua)->delete(route('clinic.slots.open', $v['slot']->id));
        expect(BlockedSlot::find($v['slot']->id))->toBeNull();
    } finally {
        \Illuminate\Support\Carbon::setTestNow();
    }
});
