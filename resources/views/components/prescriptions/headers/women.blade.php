{{-- Women & Obstetrics: غصن نباتي على الجانبين، لون وردي دافئ --}}
<header class="rxw-head bq-rx-women">
    <svg class="rxw-top" viewBox="0 0 148 14" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 0H148V7C120 14 96 3 70 8S22 13 0 6Z" fill="#fbeef3" />
    </svg>
    <div class="rxw-name-row">
        <svg class="rxw-sprig" viewBox="0 0 60 30" aria-hidden="true">
            <path d="M2 26C18 24 34 18 56 6" fill="none" stroke="#b4527a" stroke-width="1" stroke-linecap="round" />
            <g fill="#b4527a" opacity=".85">
                <path d="M12 22c-1-6 2-10 7-11 1 6-2 10-7 11z" />
                <path d="M20 21c3-5 8-6 12-4-3 5-8 6-12 4z" />
                <path d="M30 17c0-6 3-9 8-10 0 6-3 9-8 10z" />
                <path d="M38 13c3-4 8-5 11-3-3 4-8 5-11 3z" />
                <circle cx="56" cy="6" r="1.8" />
            </g>
        </svg>
        <div class="rxw-id">
            @if (!blank($doctor?->clinic_name))
        <p class="rxw-clinic">{{ $doctor->clinic_name }}</p>
    @endif
            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>
            @if (!blank($doctor?->specialty?->title))
        <p class="rxw-spec">{{ $doctor->specialty->title }}</p>
    @endif
        </div>
        <svg class="rxw-sprig rxw-flip" viewBox="0 0 60 30" aria-hidden="true">
            <path d="M2 26C18 24 34 18 56 6" fill="none" stroke="#b4527a" stroke-width="1" stroke-linecap="round" />
            <g fill="#b4527a" opacity=".85">
                <path d="M12 22c-1-6 2-10 7-11 1 6-2 10-7 11z" />
                <path d="M20 21c3-5 8-6 12-4-3 5-8 6-12 4z" />
                <path d="M30 17c0-6 3-9 8-10 0 6-3 9-8 10z" />
                <path d="M38 13c3-4 8-5 11-3-3 4-8 5-11 3z" />
                <circle cx="56" cy="6" r="1.8" />
            </g>
        </svg>
    </div>
    <div class="rxw-contact">
    @if (!blank($doctor?->phone))
        <span class=""><em class="rxw-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
    @endif
    @if (!blank($doctor?->whatsapp))
        <span class=""><em class="rxw-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
    @endif
    @if (!blank($doctor?->address))
        <span class=""><em class="rxw-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
    @endif
    </div>
</header>
