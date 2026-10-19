<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1020">

    <title>@yield('title')</title>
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
    <link rel="stylesheet" href="{{ asset('css/components/gallery.css') }}?v={{ @filemtime(public_path('css/components/gallery.css')) ?: time() }}">

    {{-- Doctor Dashboard Base --}}
    <link rel="stylesheet" href="{{ asset('css/doctor/dashboard/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/dashboard/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/theme.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/dashboard/readability/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/dashboard/readability/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/doctor/dashboard/ux.css') }}">
    @stack('extra_style')
</head>


<body>

    <x-home.info.flash-message />

    <div class="app">

        <div class="background">
            <div class="grid-bg"></div>
            <div class="blob one"></div>
            <div class="blob two"></div>
        </div>


        <div class="overlay" id="overlay" data-action="closeSidebar">
        </div>

        <x-doctor.dashboard.sidebar :doctor="$doctor" :doctorname="$doctor_name" />

        <main class="main">

            <x-doctor.dashboard.header :doctor="$doctor" :doctorname="$doctor_name" :notifications="$notificationsheader" />


            @yield('content')

            <x-doctor.dashboard.footer />
