@extends('errors.layouts.app')

@section('title', 'الخدمة غير متاحة مؤقتًا')
@section('code', '503')
@section('tone', 'maintenance')
@section('heading', 'نُجري تحسينات على الخدمة')

@section('description')
    الخدمة غير متاحة مؤقتًا بسبب أعمال صيانة أو ضغط مرتفع. سنعود قريبًا، شكرًا لصبرك.
@endsection

@section('illustration')
    <x-errors.illustration type="service-unavailable" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" :back="false" />
@endsection

@php
    $retryAfter = isset($exception) && method_exists($exception, 'getHeaders') ? ($exception->getHeaders()['Retry-After'] ?? null) : null;
@endphp
@if (is_numeric($retryAfter) && (int) $retryAfter > 0)
@section('note')
    يمكنك المحاولة مجددًا بعد <strong data-error-countdown="{{ (int) $retryAfter }}">{{ (int) $retryAfter }}</strong> ثانية.
@endsection
@endif
