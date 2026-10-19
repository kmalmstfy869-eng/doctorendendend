<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="bq-no-print"> @yield('title') </title>
    <meta name="description" content="ملخص يومي لحالة العيادة: الحجوزات، الطابور، المواعيد والإيرادات.">
    <meta property="og:title" content="لوحة التحكم">
    <meta property="og:description" content="ملخص يومي لحالة العيادة: الحجوزات، الطابور، المواعيد والإيرادات.">
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('logo/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo/favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha384-nRgPTkuX86pH8yjPJUAFuASXQSSl2/bBUiNV47vSYpKFxHJhbcrGnmlYpYJMeD7a" crossorigin="anonymous">
    
    {{-- Core & Design Tokens --}}
    <link rel="stylesheet" href="{{ asset('css/core/variables.css') }}?v={{ @filemtime(public_path('css/core/variables.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/core/reset.css') }}?v={{ @filemtime(public_path('css/core/reset.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/core/typography.css') }}?v={{ @filemtime(public_path('css/core/typography.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/core/utilities.css') }}?v={{ @filemtime(public_path('css/core/utilities.css')) ?: time() }}">

    {{-- Components --}}
    <link rel="stylesheet" href="{{ asset('css/components/buttons.css') }}?v={{ @filemtime(public_path('css/components/buttons.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/components/cards.css') }}?v={{ @filemtime(public_path('css/components/cards.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/components/badges.css') }}?v={{ @filemtime(public_path('css/components/badges.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/components/tables.css') }}?v={{ @filemtime(public_path('css/components/tables.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/components/forms.css') }}?v={{ @filemtime(public_path('css/components/forms.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/components/empty-state.css') }}?v={{ @filemtime(public_path('css/components/empty-state.css')) ?: time() }}">

    <link rel="stylesheet" href="{{ asset('css/doctor/clinic/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clinic/theme.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/clinic/responsive.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.js" integrity="sha384-cztVf4nptt4arwI8Ixfn8naubPgxH22BSvA0CuqFUCulIT+dgnb18vSqiZbbPDL1" crossorigin="anonymous" defer></script>
    @stack('extra_style')
    <link rel="stylesheet" href="{{ asset('css/clinic-tw.css') }}?v={{ @filemtime(public_path('css/clinic-tw.css')) ?: time() }}">
</head>

<body class="min-h-screen w-full overflow-x-hidden bg-background text-foreground">
<x-home.info.flash-message/>
    <x-doctor.clinic.sidebar />
    <div id="drawer-overlay" class="clinic-no-print fixed inset-0 z-40 hidden bg-foreground/45 lg:hidden"
        style="backdrop-filter:blur(2px)">
    </div>

    <div class="clinic-content-area">

        <x-doctor.clinic.header />

        @yield('content')

    </div>
  <script src="{{ asset('js/clinic/alpine-components.js') }}?v={{ @filemtime(public_path('js/clinic/alpine-components.js')) ?: time() }}"></script>
@include('partials.alpine')
    <script src="{{ asset('js/core/csp-handlers.js') }}"></script>
<script src="{{ asset('js/clinic/app.js') }}"></script>
    @stack('extra_java')
    @stack('extra_scripts')
    @stack('scripts')
</body>

</html>
