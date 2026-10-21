@extends('errors.layouts.app')

@section('title', 'بوابة غير صالحة')
@section('code', '502')
@section('tone', 'danger')
@section('heading', 'انقطع الاتصال بين خوادمنا')

@section('description')
    تلقّى الخادم استجابة غير صالحة من خدمة مرتبطة به. غالبًا ما تكون المشكلة مؤقتة.
@endsection

@section('illustration')
    <x-errors.illustration type="bad-gateway" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection
