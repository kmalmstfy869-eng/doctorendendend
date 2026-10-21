{{-- Fallback for any 4xx code without a dedicated view. --}}
@extends('errors.layouts.app')

@section('title', 'تعذّر إكمال الطلب')
@section('tone', 'warning')
@section('heading', 'تعذّر إكمال طلبك')
@section('description', 'حدثت مشكلة في الطلب منعت عرض هذه الصفحة. تحقق من الرابط وحاول مرة أخرى.')

@section('illustration')
    <x-errors.illustration type="bad-request" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
