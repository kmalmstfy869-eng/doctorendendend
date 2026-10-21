@extends('errors.layouts.app')

@section('title', 'طلبات كثيرة')
@section('code', '429')
@section('tone', 'warning')
@section('heading', 'مهلًا، طلبات كثيرة في وقت قصير')

@section('description')
    لحماية الخدمة واستقرارها أوقفنا الطلبات مؤقتًا. خذ استراحة قصيرة ثم حاول مرة أخرى.
@endsection

@section('illustration')
    <x-errors.illustration type="rate-limit" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection

@php
    $retryAfter = isset($exception) && method_exists($exception, 'getHeaders') ? ($exception->getHeaders()['Retry-After'] ?? null) : null;
@endphp
@if (is_numeric($retryAfter) && (int) $retryAfter > 0)
@section('note')
    يمكنك المحاولة مجددًا بعد <strong data-error-countdown="{{ (int) $retryAfter }}">{{ (int) $retryAfter }}</strong> ثانية.
@endsection
@endif
