{{-- Specialty Neutral: حرف أول في مربع، شريط تواصل بثلاث خانات --}}
@php
    $drName = $doctor?->user?->name ?? Auth::user()?->name ?? '';
@endphp
<header class="rxu-head bq-rx-neutral">
    <i class="rxu-bar"></i>
    <div class="rxu-top">
        <span class="rxu-mono">{{ mb_substr($drName, 0, 1) }}</span>
        <div class="rxu-id">
            @if (!blank($doctor?->clinic_name))
            <p class="rxu-clinic">{{ $doctor->clinic_name }}</p>
        @endif
            <h1>د. {{ $drName }}</h1>
            @if (!blank($doctor?->specialty?->title))
            <p class="rxu-spec">{{ $doctor->specialty->title }}</p>
        @endif
        </div>
    </div>
    <div class="rxu-contact">
        @if (!blank($doctor?->phone))
            <span class=""><em class="rxu-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
        @endif
        @if (!blank($doctor?->whatsapp))
            <span class=""><em class="rxu-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
        @endif
        @if (!blank($doctor?->address))
            <span class=""><em class="rxu-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
        @endif
    </div>
</header>
