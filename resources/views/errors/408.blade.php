@extends('errors.layouts.app')

@section('title', 'انتهت مهلة الطلب')
@section('code', '408')
@section('tone', 'warning')
@section('heading', 'استغرق الطلب وقتًا أطول من المتوقع')

@section('description')
    لم يكتمل طلبك خلال المدة المسموح بها، وقد يكون ذلك بسبب بطء الاتصال. أعد المحاولة بعد لحظات.
@endsection

@section('illustration')
    <x-errors.illustration type="timeout" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" />
@endsection
