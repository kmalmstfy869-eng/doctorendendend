@props(['doctor', 'template' => null])

@php
    $key = \App\Support\PrescriptionTemplates::resolve($template ?? $doctor?->prescription_template);
@endphp

{{-- بيتحمّل CSS القالب المختار بس --}}
@once
    <link rel="stylesheet" href="{{ asset('css/prescriptions/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/prescriptions/' . $key . '.css') }}">
@endonce

{{-- للزيارة وملف المريض: التصميم الأصلي ثابت --}}
<template id="bq-print-header-tpl">
    @include('components.prescriptions.headers.classic')
</template>

<template id="bq-print-footer-tpl">
    @include('components.prescriptions.footers.classic')
</template>

{{-- للروشتة: هيدر وفوتر القالب المختار (print.js بيستخدمهم لو موجودين) --}}
<template id="bq-print-header-rx-tpl">
    @include('components.prescriptions.headers.' . $key)
</template>

<template id="bq-print-footer-rx-tpl">
    @include('components.prescriptions.footers.' . $key)
</template>
