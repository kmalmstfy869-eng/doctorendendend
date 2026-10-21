{{-- Fallback for any 5xx code without a dedicated view. --}}
@extends('errors.layouts.app')

@section('title', 'خطأ في الخادم')
@section('tone', 'danger')
@section('heading', 'حدثت مشكلة من جهتنا')
@section('description', 'واجه الخادم مشكلة مؤقتة أثناء معالجة طلبك. حاول مجددًا بعد قليل.')

@section('illustration')
    <x-errors.illustration type="server-error" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection
