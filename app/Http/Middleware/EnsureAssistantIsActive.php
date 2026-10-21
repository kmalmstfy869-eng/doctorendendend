<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAssistantIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // مش مساعد → يكمل عادي
        if (! $user->doctorAssistant) {
            return $next($request);
        }

        // 1) الحساب موقوف من الطبيب
        if (! $user->doctorAssistant->is_active) {
            return $this->kick($request, 'تم إيقاف حسابك من قِبل الطبيب.');
        }

        // 2) اشتراك الطبيب منتهي أو الباقة مش Clinic System
        $doctor = $user->clinicDoctor();

        if (! $doctor || ! $doctor->hasFeature('clinic_system')) {
            return $this->kick(
                $request,
                'اشتراك الطبيب الحالي لا يتيح استخدام حسابات المساعدين.'
            );
        }

        return $next($request);
    }

    private function kick(Request $request, string $message): Response
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', $message);
    }
}