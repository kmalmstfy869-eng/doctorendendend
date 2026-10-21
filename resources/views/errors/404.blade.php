@extends('errors.layouts.app')

@section('title', 'الصفحة غير موجودة')
@section('code', '404')
@section('tone', 'info')
@section('heading', 'الصفحة غير موجودة')

@section('description')
    يبدو أن الصفحة التي تبحث عنها غير موجودة أو تم نقلها إلى مكان آخر. لا تقلق، يمكنك العودة إلى الصفحة الرئيسية أو استخدام الروابط أدناه.
@endsection

@section('illustration')
    <x-errors.illustration type="not-found" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
