<?php

use App\Http\Middleware\admin;
use App\Http\Middleware\DoctorAssistant;
use App\Http\Middleware\DoctorBookingOrAssistant;
use App\Http\Middleware\DoctorClinicSystemOrAssistant;
use App\Http\Middleware\DoctorMiddleware;
use App\Http\Middleware\EnsureAssistantIsActive;
use App\Http\Middleware\EnsureDoctorApproved;
use App\Http\Middleware\LoadDoctor;
use App\Http\Middleware\NoIndexPrivate;
use App\Http\Middleware\NoStoreAuthenticated;
use App\Http\Middleware\Redirect_Assistant;
use App\Http\Middleware\RedirectAdmin;
use App\Http\Middleware\RedirectDoctor;
use App\Http\Middleware\RequireVerifiedEmail;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SubscriptionMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->trustHosts(
            at: fn () => config('security.trusted_hosts') ?: ['(?!)'],
            subdomains: false,
        );

        $middleware->trustProxies(
            at: [
                '103.21.244.0/22',
                '103.22.200.0/22',
                '103.31.4.0/22',
                '104.16.0.0/13',
                '104.24.0.0/14',
                '108.162.192.0/18',
                '131.0.72.0/22',
                '141.101.64.0/18',
                '162.158.0.0/15',
                '172.64.0.0/13',
                '173.245.48.0/20',
                '188.114.96.0/20',
                '190.93.240.0/20',
                '197.234.240.0/22',
                '198.41.128.0/17',
                '2400:cb00::/32',
                '2606:4700::/32',
                '2803:f800::/32',
                '2405:b500::/32',
                '2405:8100::/32',
                '2a06:98c0::/29',
                '2c0f:f248::/32',
            ],
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );

        $middleware->append(SecurityHeaders::class);
        $middleware->append(NoIndexPrivate::class);
        $middleware->append(NoStoreAuthenticated::class);
        $middleware->authenticateSessions();
        $middleware->alias([

            'is_admin' => admin::class,
            'redirect_admin' => RedirectAdmin::class,
            'redirect_doctor' => RedirectDoctor::class,
            'doctor' => DoctorMiddleware::class,
            'load_doctor' => LoadDoctor::class,
            'subscription' => SubscriptionMiddleware::class,
            'assistant' => DoctorAssistant::class,
            'redirect_assistant' => Redirect_Assistant::class,
            'doctorbookingorassistant' => DoctorBookingOrAssistant::class,
            'doctorclinicsystemorassistant' => DoctorClinicSystemOrAssistant::class,
            'assistant_isactive' => EnsureAssistantIsActive::class,
            'loginverified' => RequireVerifiedEmail::class,
            'doctor_approved' => EnsureDoctorApproved::class,

        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

    })

    ->create();
