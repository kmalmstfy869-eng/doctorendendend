<?php

function ilSrc(string $p): string { return file_get_contents(base_path($p)); }
test("il subscribe doctor clinic_images array has max", function () {
    expect(preg_match("/\x27clinic_images\x27 => \[\s*\x27nullable\x27,\s*\x27array\x27,\s*\x27max:3\x27/", ilSrc("app/Http/Requests/SubscribeDoctor.php")))->toBe(1);
});
test("il job description has max", function () {
    expect(preg_match("/\x27description\x27\s*=>\s*\[[^\]]*\x27max:5000\x27/", ilSrc("app/Http/Requests/StoreJobRequest.php")))->toBe(1);
});
test("il admin notification message has max", function () {
    expect(preg_match("/\x27message\x27 => \[[^\]]*\x27max:2000\x27/", ilSrc("app/Http/Requests/Admin/SendDoctorNotificationRequest.php")))->toBe(1);
});
test("il like searches are escaped", function (string $file) {
    expect(ilSrc($file))->not->toMatch("/\x27like\x27, \"[^\"]*\{\\$(search|q)\}/");
})->with(["app/Http/Controllers/Clinic/PaymentController.php","app/Http/Controllers/Clinic/PatientsController.php","app/Http/Controllers/Doctor/DoctorReviewsController.php","app/Http/Controllers/Clinic/BookingController.php"]);
