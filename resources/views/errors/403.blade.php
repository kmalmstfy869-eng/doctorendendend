@extends('errors.layouts.app')

@section('title', 'الوصول غير مسموح')
@section('code', '403')
@section('tone', 'danger')
@section('heading', 'عذرًا، لا تملك صلاحية الوصول')

@section('description')
    هذه الصفحة محمية ولا تتوفر لحسابك صلاحية عرضها. إذا كنت تعتقد أن هذا خطأ، تواصل مع مسؤول النظام.
@endsection

@section('illustration')
    <x-errors.illustration type="forbidden" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
