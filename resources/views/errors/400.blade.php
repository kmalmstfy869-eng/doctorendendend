@extends('errors.layouts.app')

@section('title', 'طلب غير صالح')
@section('code', '400')
@section('tone', 'warning')
@section('heading', 'تعذّر فهم الطلب')

@section('description')
    وصل طلبك بصيغة لم نتمكن من معالجتها. تحقق من الرابط أو البيانات المُرسلة ثم حاول مرة أخرى.
@endsection

@section('illustration')
    <x-errors.illustration type="bad-request" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
