@extends('errors.layouts.app')

@section('title', 'طريقة الطلب غير مدعومة')
@section('code', '405')
@section('tone', 'warning')
@section('heading', 'هذا الرابط لا يقبل هذه الطريقة')

@section('description')
    أُرسل الطلب بطريقة لا يدعمها هذا الرابط، وغالبًا ما يحدث ذلك عند فتح رابط نموذج مباشرة من شريط العنوان.
@endsection

@section('illustration')
    <x-errors.illustration type="method-not-allowed" />
@endsection

@section('actions')
    <x-errors.actions />
@endsection
