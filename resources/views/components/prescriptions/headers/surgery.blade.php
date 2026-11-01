{{-- General Surgery: ماستهيد رسمي، شارة سداسية بمشرط وصليب طبي --}}
<header class="rxs-head bq-rx-surgery">

    <div class="rxs-topbar"></div>

    <div class="rxs-top">

        <span class="rxs-emblem">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                @include('components.prescriptions.partials.surgery-logo', ['grip' => '#9f1239'])
            </svg>
        </span>

        <div class="rxs-id">
            @if (!blank($doctor?->clinic_name))
                <p class="rxs-clinic">{{ $doctor->clinic_name }}</p>
            @endif
            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>
        </div>

        <dl class="rxs-contact">
            @if (!blank($doctor?->phone))
                <div>
                    <dt>@include('components.prescriptions.partials.icon', ['n' => 'phone', 's' => 11])</dt>
                    <dd>{{ $doctor->phone }}</dd>
                </div>
            @endif
            @if (!blank($doctor?->whatsapp))
                <div>
                    <dt>@include('components.prescriptions.partials.icon', ['n' => 'whatsapp', 's' => 11])</dt>
                    <dd>{{ $doctor->whatsapp }}</dd>
                </div>
            @endif
            @if (!blank($doctor?->address))
                <div>
                    <dt>@include('components.prescriptions.partials.icon', ['n' => 'pin', 's' => 11])</dt>
                    <dd>{{ $doctor->address }}</dd>
                </div>
            @endif
        </dl>

    </div>

    <div class="rxs-strip">
        <span>{{ $doctor?->specialty?->title ?? 'جراحة عامة' }}</span>
        <span class="rxs-dots"><i></i><i></i><i></i></span>
    </div>

</header>
