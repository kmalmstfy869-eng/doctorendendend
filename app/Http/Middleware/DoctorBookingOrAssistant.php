<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DoctorBookingOrAssistant
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->role === 'assistant' && $user->doctorAssistant && $user->clinicDoctor()?->status !== 'approved') {
            $msg = "\u{062D}\u{0633}\u{0627}\u{0628} \u{0637}\u{0628}\u{064A}\u{0628}\u{0643} \u{0644}\u{0645} \u{064A}\u{062A}\u{0645} \u{0642}\u{0628}\u{0648}\u{0644}\u{0647} \u{0628}\u{0639}\u{062F}. \u{062A}\u{0645} \u{062A}\u{0633}\u{062C}\u{064A}\u{0644} \u{062E}\u{0631}\u{0648}\u{062C}\u{0643}.";

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', $msg)
                ->withErrors(['email' => $msg]);
        }

        if (! Auth::user()->can('use-booking-feature')) {
            return redirect()->route('doctor.dashboard')->with(
                'error',
                'هذه الميزة غير متاحة ضمن اشتراك العيادة الحالي، أو ليس لديك صلاحية للوصول إليها.'
            );
        }

        return $next($request);
    }
}