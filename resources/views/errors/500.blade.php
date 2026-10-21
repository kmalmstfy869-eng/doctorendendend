@extends('errors.layouts.app')

@section('title', 'خطأ داخلي في الخادم')
@section('code', '500')
@section('tone', 'danger')
@section('heading', 'حدث خلل غير متوقع')

@section('description')
    واجه النظام مشكلة داخلية أثناء معالجة طلبك. تم تسجيل المشكلة وسنعمل على حلها، ويمكنك المحاولة مجددًا بعد قليل.
@endsection

@section('illustration')
    <x-errors.illustration type="server-error" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection
