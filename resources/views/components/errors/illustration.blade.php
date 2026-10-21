@props(['type' => 'not-found'])
@php
    $safeType = preg_replace('/[^a-z0-9\-]/', '', strtolower($type)) ?: 'not-found';
@endphp
<figure {{ $attributes->merge(['class' => 'error-illustration error-illustration--'.$safeType]) }}>
    <span class="error-illustration__halo" aria-hidden="true"></span>
    <img
        class="error-illustration__img"
        src="{{ asset('errors/illustrations/'.$safeType.'.svg') }}"
        alt=""
        width="520"
        height="440"
        decoding="async"
    >
    <span class="error-illustration__spark error-illustration__spark--1" aria-hidden="true"></span>
    <span class="error-illustration__spark error-illustration__spark--2" aria-hidden="true"></span>
    <span class="error-illustration__spark error-illustration__spark--3" aria-hidden="true"></span>
</figure>
