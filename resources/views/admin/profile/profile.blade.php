@extends('admin.layout.app')

@section('title', config('app.name') . ' | ملفك الشخصي')
@section('content')

    @include('settings.index')

@endsection
