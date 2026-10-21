@extends('errors.layouts.app')

@section('title', 'يلزم تسجيل الدخول')
@section('code', '401')
@section('tone', 'info')
@section('heading', 'هذه الصفحة تتطلب تسجيل الدخول')

@section('description')
    للوصول إلى هذا المحتوى يجب أن تكون مسجّلًا الدخول. سجّل دخولك ثم أعد المحاولة.
@endsection

@section('illustration')
    <x-errors.illustration type="unauthorized" />
@endsection

@section('actions')
    <x-errors.actions primary="login" :login="true" />
@endsection
