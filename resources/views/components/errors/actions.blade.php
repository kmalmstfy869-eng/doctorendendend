{{--
    Action buttons.
    Props: primary (home|retry|login), home, back, retry, login (bool), retryLabel, retryUrl
    - "back" is hidden by default and revealed by errors.js only if a same-site history entry exists.
    - "login" renders only when a login destination is configured or a route named "login" exists.
--}}
@props([
    'primary' => 'home',
    'home' => true,
    'back' => true,
    'retry' => false,
    'login' => false,
    'retryLabel' => 'إعادة المحاولة',
    'retryUrl' => null,
])
@php
    $homeUrl = config('error-pages.home_url') ?: url('/');
    $loginUrl = config('error-pages.login_url')
        ?: (\Illuminate\Support\Facades\Route::has('login') ? route('login') : null);
    $retryHref = $retryUrl ?: request()->fullUrl();

    $buttons = [];
    if ($retry) $buttons['retry'] = ['href' => $retryHref, 'label' => $retryLabel, 'icon' => 'retry'];
    if ($login && $loginUrl) $buttons['login'] = ['href' => $loginUrl, 'label' => 'تسجيل الدخول', 'icon' => 'login'];
    if ($home) $buttons['home'] = ['href' => $homeUrl, 'label' => 'العودة للرئيسية', 'icon' => 'home'];

    if (! isset($buttons[$primary])) $primary = array_key_first($buttons);
    if ($primary) $buttons = [$primary => $buttons[$primary]] + $buttons;
@endphp
@foreach ($buttons as $key => $btn)
    <a href="{{ $btn['href'] }}" class="error-btn {{ $key === $primary ? 'error-btn--primary' : 'error-btn--ghost' }}" @if($key === 'retry') data-error-retry @endif>
        <x-errors.icon :name="$btn['icon']" />
        <span>{{ $btn['label'] }}</span>
    </a>
@endforeach
@if ($back)
    <a href="{{ $homeUrl }}" class="error-btn error-btn--ghost" data-error-back hidden>
        <span>الرجوع للصفحة السابقة</span>
        <x-errors.icon name="arrow" />
    </a>
@endif
