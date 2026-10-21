@php
    $errorBrand = config('error-pages.brand') ?: config('app.name', 'Laravel');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="#f5f8ff" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0b1328" media="(prefers-color-scheme: dark)">
<title>@yield('title') — {{ $errorBrand }}</title>
<link rel="stylesheet" href="{{ asset('errors/css/errors.css') }}">
<link rel="stylesheet" href="{{ asset('errors/css/errors-animations.css') }}">
@stack('styles')
<link rel="icon" type="image/png" href="{{ asset('logo/favicon.png') }}">
<link rel="shortcut icon" href="{{ asset('logo/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('logo/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">

