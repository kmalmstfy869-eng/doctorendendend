{{-- Executive Elegant: ورقة بإطار ذهبي مزدوج، هيدر متماثل بحرف أول داخل حلقة --}}
@php
    $drName = $doctor?->user?->name ?? Auth::user()?->name ?? '';
@endphp
<header class="rxe-head bq-rx-executive">

    <i class="rxe-frame"></i>

    <div class="rxe-mono"><span>{{ mb_substr($drName, 0, 1) }}</span></div>

    <h1>د. {{ $drName }}</h1>

    @if (!blank($doctor?->specialty?->title))
        <p class="rxe-spec"><i></i><span>{{ $doctor->specialty->title }}</span><i></i></p>
    @endif

    @if (!blank($doctor?->clinic_name))
        <p class="rxe-clinic">{{ $doctor->clinic_name }}</p>
    @endif

    <div class="rxe-orn"><i></i><b></b><i></i></div>

    <div class="rxe-contact">
        @if (!blank($doctor?->phone))
            <span><em>@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
        @endif
        @if (!blank($doctor?->whatsapp))
            <span><em>@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
        @endif
        @if (!blank($doctor?->address))
            <span><em>@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
        @endif
    </div>

</header>
