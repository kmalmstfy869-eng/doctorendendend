@extends('errors.layouts.app')

@section('title', 'انتهت مهلة البوابة')
@section('code', '504')
@section('tone', 'danger')
@section('heading', 'تأخّر رد الخادم')

@section('description')
    لم يصلنا رد من خدمة مرتبطة في الوقت المحدد. أعد المحاولة بعد لحظات.
@endsection

@section('illustration')
    <x-errors.illustration type="timeout" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection
