@extends('errors.layouts.app')

@section('title', 'انتهت صلاحية الجلسة')
@section('code', '419')
@section('tone', 'warning')
@section('heading', 'انتهت صلاحية الجلسة')

@section('description')
    لحماية بياناتك، انتهت صلاحية هذه الصفحة بعد فترة من عدم النشاط. ارجع إلى الصفحة السابقة وحدّثها ثم أعد إرسال النموذج.
@endsection

@section('illustration')
    <x-errors.illustration type="session-expired" />
@endsection

@section('actions')
    <x-errors.actions primary="retry" :retry="true" retry-label="تحديث الصفحة السابقة" :retry-url="url()->previous()" :login="true" />
@endsection

@section('note', 'لم يُحفظ آخر إجراء قمت به؛ قد تحتاج إلى إعادة إدخال البيانات.')
