@php
    $seoRaw = fn (string $key): string => trim(html_entity_decode($__env->yieldContent($key), ENT_QUOTES, 'UTF-8'));
    $seoPath = request()->path() === '/' ? '' : request()->path();
    $seoTitle = $seoRaw('title') ?: config('app.name');
    $seoDesc = $seoRaw('meta_description') ?: trans('seo.home_desc', ['app' => config('app.name')], 'ar');
    $seoCanonical = $seoRaw('canonical') ?: rtrim((string) config('app.url'), '/') . '/' . ltrim($seoPath, '/');
    $seoRobots = $seoRaw('robots');
    $seoImage = asset('logo/og-binatabib.jpg');
@endphp
<meta name="description" content="{{ $seoDesc }}">
<link rel="canonical" href="{{ $seoCanonical }}">
@if ($seoRobots !== '')
<meta name="robots" content="{{ $seoRobots }}">
@endif
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:locale" content="ar_AR">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ config('app.name') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ config('app.name') }}">
@stack('jsonld')