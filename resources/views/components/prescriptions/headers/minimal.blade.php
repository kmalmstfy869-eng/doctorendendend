{{-- Minimal Clean: اسم كبير بمحاذاة البداية، بيانات التواصل مرصوصة، خط سفلي واحد --}}
<header class="rxi-head bq-rx-minimal">
    <div class="rxi-id">
        @if (!blank($doctor?->clinic_name))
            <p class="rxi-clinic">{{ $doctor->clinic_name }}</p>
        @endif
        <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>
        @if (!blank($doctor?->specialty?->title))
            <p class="rxi-spec">{{ $doctor->specialty->title }}</p>
        @endif
    </div>
    <div class="rxi-contact">
        @if (!blank($doctor?->phone))
            <span class=""><em class="rxi-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</em>{{ $doctor->phone }}</span>
        @endif
        @if (!blank($doctor?->whatsapp))
            <span class=""><em class="rxi-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</em>{{ $doctor->whatsapp }}</span>
        @endif
        @if (!blank($doctor?->address))
            <span class=""><em class="rxi-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</em>{{ $doctor->address }}</span>
        @endif
    </div>
</header>
