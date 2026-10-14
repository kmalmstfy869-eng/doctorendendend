<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDoctorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($user->clinicDoctor()?->status !== 'approved') {
            if ($user->role === 'assistant') {
                $msg = 'حساب طبيبك لم يتم قبوله بعد. تم تسجيل خروجك.';

                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', $msg)
                    ->withErrors(['email' => $msg]);
            }

            return redirect()->route('doctor.dashboard')
                ->with('error', 'هذه الصفحة تتاح بعد قبول حسابك.');
        }

        return $next($request);
    }
}
