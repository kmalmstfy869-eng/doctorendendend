@extends('admin.layout.app')

@section('title', config('app.name') . ' | ملفك الشخصي')
@section('content')

    @include('settings.index')

@endsection
@push('extra_style')
<link rel="stylesheet" href="{{ asset('css/home/settings.css') }}?v={{ @filemtime(public_path('css/home/settings.css')) ?: time() }}">
@endpush