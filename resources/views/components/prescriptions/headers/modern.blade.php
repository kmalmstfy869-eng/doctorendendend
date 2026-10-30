{{-- Modern Blue: ثلاثة أعمدة (تواصل / الطبيب / الشعار)، لوحة تواصل بحافة مائلة --}}
<header class="rxm-head bq-rx-modern">

    <i class="rxm-stripe"></i>

    <aside class="rxm-contact">
        @if (!blank($doctor?->phone))
            <div class="rxm-ci">
                <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'phone'])</span>
                <span class="rxm-ct">{{ $doctor->phone }}</span>
            </div>
        @endif

        @if (!blank($doctor?->whatsapp))
            <div class="rxm-ci">
                <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])</span>
                <span class="rxm-ct">{{ $doctor->whatsapp }}</span>
            </div>
        @endif

        @if (!blank($doctor?->address))
            <div class="rxm-ci">
                <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'pin'])</span>
                <span class="rxm-ct rxm-addr">{{ $doctor->address }}</span>
            </div>
        @endif
    </aside>

    <div class="rxm-doctor">
        <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>

        @if (!blank($doctor?->specialty?->title))
            <p class="rxm-spec">{{ $doctor->specialty->title }}</p>
        @endif

        <i class="rxm-rule"></i>

        @if (!blank($doctor?->clinic_name))
            <span class="rxm-clinic">
                <span class="rxm-clinic-ico">@include('components.prescriptions.partials.icon', ['n' => 'building'])</span>
                {{ $doctor->clinic_name }}
            </span>
        @endif
    </div>

    <div class="rxm-brand">
        <span class="rxm-logo">@include('components.prescriptions.partials.logo', ['gid' => 'rxm-logo-h'])</span>
        <div class="rxm-brand-name">
            <b>BinaTabib</b>
            <strong>{{ config('app.name') }}</strong>
        </div>
        <small>أقرب للطبيب .. أسهل لحياتك</small>
    </div>

</header>
