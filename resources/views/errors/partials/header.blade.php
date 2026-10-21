@php
    $errorBrand = config('error-pages.brand') ?: config('app.name', 'Laravel');
    $errorHome = config('error-pages.home_url') ?: url('/');
    $errorNav = array_slice((array) config('error-pages.links', []), 0, 5);
    $errorLogin = config('error-pages.login_url')
        ?: (\Illuminate\Support\Facades\Route::has('login') ? route('login') : null);
@endphp
@if (config('error-pages.show_header', true))
<header class="error-page__header">
    <a href="{{ $errorHome }}" class="error-page__brand" aria-label="{{ $errorBrand }} — الصفحة الرئيسية">
        <span class="error-page__brand-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="32" height="32"><path d="M16 28S3 20.2 3 11.6A6.6 6.6 0 0 1 16 8.4a6.6 6.6 0 0 1 13 3.2C29 20.2 16 28 16 28Z" fill="currentColor"/><path d="M6 15h5l2-4 3 8 2.5-6 1.5 2h6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="error-page__brand-name">{{ $errorBrand }}</span>
    </a>

    @if (count($errorNav))
        <nav class="error-page__nav" aria-label="روابط الموقع">
            @foreach ($errorNav as $item)
                <a href="{{ $item['url'] ?? '#' }}" class="error-page__nav-link">{{ $item['label'] ?? '' }}</a>
            @endforeach
        </nav>
    @endif


</header>
@endif
