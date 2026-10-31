{{-- Dental: موجة تيل علوية، شارة سن، شرائح تواصل --}}
<header class="rxd-head bq-rx-dental">
    <svg class="rxd-wave" viewBox="0 0 148 16" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 0H148V9C124 15 100 4 74 9S24 15 0 8Z" fill="#d6f1ef" />
        <path d="M0 0H148V5C122 11 98 1 72 5S22 11 0 4Z" fill="#12a4a0" />
    </svg>
    <div class="rxd-top">
        <span class="rxd-badge">@include('components.prescriptions.partials.icon', ['n' => 'tooth'])</span>
        <div class="rxd-id">
            @if (!blank($doctor?->clinic_name))
        <p class="rxd-clinic">{{ $doctor->clinic_name }}</p>
    @endif
            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>
            @if (!blank($doctor?->specialty?->title))
        <p class="rxd-spec">{{ $doctor->specialty->title }}</p>
    @endif
        </div>
    </div>
    <div class="rxd-contact">
    @if (!blank($doctor?->phone))
        <span class=""><em class="rxd-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
    @endif
    @if (!blank($doctor?->whatsapp))
        <span class=""><em class="rxd-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
    @endif
    @if (!blank($doctor?->address))
        <span class=""><em class="rxd-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
    @endif
    </div>
</header>
