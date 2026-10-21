<?php

use Illuminate\Support\Facades\File;

it('ships the clinic dashboard polling script', function () {
    $js = File::get(public_path('js/clinic/dashboard.js'));
    expect($js)->toContain('ClinicDashboardConfig')->toContain('queueDataUrl')->toContain('60000')->toContain('visibilitychange')->toContain('queueHtml')->toContain('stat-slots-blocked');
});
