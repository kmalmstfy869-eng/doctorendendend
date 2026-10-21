@extends('errors.layouts.app')

@section('title', 'بيانات غير صالحة')
@section('code', '422')
@section('tone', 'warning')
@section('heading', 'تعذّرت معالجة البيانات المُرسلة')

@section('description')
    بعض المعلومات المُدخلة غير مكتملة أو بصيغة غير صحيحة. راجع الحقول ثم أرسلها مرة أخرى.
@endsection

@section('illustration')
    <x-errors.illustration type="invalid-data" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
