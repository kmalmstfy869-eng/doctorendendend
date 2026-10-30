{{-- Clinical Structured: عمود جانبي بلون واحد، هيدر منظم كنموذج مستشفى --}}
<header class="rxc-head bq-rx-clinical">

    <i class="rxc-spine"><span>{{ $doctor?->specialty?->title ?? $doctor?->clinic_name ?? '' }}</span></i>

    <div class="rxc-id">
        @if (!blank($doctor?->clinic_name))
            <p class="rxc-clinic">{{ $doctor->clinic_name }}</p>
        @endif

        <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>

        @if (!blank($doctor?->specialty?->title))
            <p class="rxc-spec">{{ $doctor->specialty->title }}</p>
        @endif
    </div>

    <dl class="rxc-contact">
        @if (!blank($doctor?->phone))
            <div><dt>هاتف</dt><dd>{{ $doctor->phone }}</dd></div>
        @endif
        @if (!blank($doctor?->whatsapp))
            <div><dt>واتساب</dt><dd>{{ $doctor->whatsapp }}</dd></div>
        @endif
        @if (!blank($doctor?->address))
            <div><dt>العنوان</dt><dd>{{ $doctor->address }}</dd></div>
        @endif
    </dl>

</header>
