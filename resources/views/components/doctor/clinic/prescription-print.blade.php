@props([
    'rx',
    'name' => null,
    'phone' => null,
    'age' => null,
    'template' => null,
])

@php
    $key = \App\Support\PrescriptionTemplates::resolve($template);
    $meds = collect($rx->medications ?? []);
    $date = $rx->prescription_date?->format('Y/m/d');
    $next = $rx->next_visit_date?->format('Y/m/d');
@endphp

<div class="bq-print-only">
    <div class="bq-rx bq-rx-{{ $key }}">
        @include('components.prescriptions.templates.' . $key)
    </div>
</div>
