
@php
    $errorCode = trim($__env->yieldContent('code')) ?: (isset($exception) && method_exists($exception, 'getStatusCode') ? (string) $exception->getStatusCode() : '');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('errors.partials.head')
</head>
<body class="error-page" data-tone="@yield('tone', 'info')" data-code="{{ $errorCode }}">
    <a href="#error-main" class="error-page__skip">تخطَّ إلى المحتوى</a>

    <div class="error-page__bg" aria-hidden="true">
        <span class="error-page__blob error-page__blob--a"></span>
        <span class="error-page__blob error-page__blob--b"></span>
        <span class="error-page__grid"></span>
    </div>

    @include('errors.partials.header')

    <main class="error-page__main" id="error-main">
        <section class="error-page__hero" aria-labelledby="error-heading">
            <div class="error-page__content">
                @include('errors.partials.code', ['code' => $errorCode])

                <h1 class="error-page__heading" id="error-heading">@yield('heading')</h1>

                <p class="error-page__description">@yield('description')</p>

                <div class="error-page__actions">
                    @hasSection('actions')
                        @yield('actions')
                    @else
                        <x-errors.actions />
                    @endif
                </div>

                @hasSection('note')
                    <p class="error-page__note">
                        <x-errors.icon name="info" />
                        <span>@yield('note')</span>
                    </p>
                @endif
            </div>

            <div class="error-page__visual">
                @yield('illustration')
            </div>
        </section>

        @section('links')
            <x-errors.helpful-links />
        @show
    </main>

    <x-errors.footer />

    <script src="{{ asset('errors/js/errors.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
