{{-- Eye Care: شريط نيلي برسمة قزحية، شريط تواصل فاتح --}}
<header class="rxy-head bq-rx-eyes">
    <div class="rxy-band">
        <svg class="rxy-iris" viewBox="0 0 60 60" aria-hidden="true">
            <g fill="none" stroke="#fff" stroke-linecap="round">
                <circle cx="30" cy="30" r="28.5" stroke-width=".6" />
                <circle cx="30" cy="30" r="23" stroke-width=".5" />
                <g stroke-width=".35"><line x1="42.00" y1="30.00" x2="52.00" y2="30.00" /><line x1="41.70" y1="32.67" x2="51.45" y2="34.90" /><line x1="40.81" y1="35.21" x2="49.82" y2="39.55" /><line x1="39.38" y1="37.48" x2="47.20" y2="43.72" /><line x1="37.48" y1="39.38" x2="43.72" y2="47.20" /><line x1="35.21" y1="40.81" x2="39.55" y2="49.82" /><line x1="32.67" y1="41.70" x2="34.90" y2="51.45" /><line x1="30.00" y1="42.00" x2="30.00" y2="52.00" /><line x1="27.33" y1="41.70" x2="25.10" y2="51.45" /><line x1="24.79" y1="40.81" x2="20.45" y2="49.82" /><line x1="22.52" y1="39.38" x2="16.28" y2="47.20" /><line x1="20.62" y1="37.48" x2="12.80" y2="43.72" /><line x1="19.19" y1="35.21" x2="10.18" y2="39.55" /><line x1="18.30" y1="32.67" x2="8.55" y2="34.90" /><line x1="18.00" y1="30.00" x2="8.00" y2="30.00" /><line x1="18.30" y1="27.33" x2="8.55" y2="25.10" /><line x1="19.19" y1="24.79" x2="10.18" y2="20.45" /><line x1="20.62" y1="22.52" x2="12.80" y2="16.28" /><line x1="22.52" y1="20.62" x2="16.28" y2="12.80" /><line x1="24.79" y1="19.19" x2="20.45" y2="10.18" /><line x1="27.33" y1="18.30" x2="25.10" y2="8.55" /><line x1="30.00" y1="18.00" x2="30.00" y2="8.00" /><line x1="32.67" y1="18.30" x2="34.90" y2="8.55" /><line x1="35.21" y1="19.19" x2="39.55" y2="10.18" /><line x1="37.48" y1="20.62" x2="43.72" y2="12.80" /><line x1="39.38" y1="22.52" x2="47.20" y2="16.28" /><line x1="40.81" y1="24.79" x2="49.82" y2="20.45" /><line x1="41.70" y1="27.33" x2="51.45" y2="25.10" /></g>
                <circle cx="30" cy="30" r="11.5" stroke-width=".8" />
            </g>
            <circle cx="30" cy="30" r="7" fill="#fff" opacity=".35" />
            <circle cx="26" cy="26" r="2.2" fill="#fff" opacity=".7" />
        </svg>
        <span class="rxy-badge">@include('components.prescriptions.partials.icon', ['n' => 'eye'])</span>
        <div class="rxy-id">
            @if (!blank($doctor?->clinic_name))
        <p class="rxy-clinic">{{ $doctor->clinic_name }}</p>
    @endif
            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>
            @if (!blank($doctor?->specialty?->title))
        <p class="rxy-spec">{{ $doctor->specialty->title }}</p>
    @endif
        </div>
    </div>
    <div class="rxy-contact">
    @if (!blank($doctor?->phone))
        <span class=""><em class="rxy-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
    @endif
    @if (!blank($doctor?->whatsapp))
        <span class=""><em class="rxy-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
    @endif
    @if (!blank($doctor?->address))
        <span class=""><em class="rxy-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
    @endif
    </div>
</header>
