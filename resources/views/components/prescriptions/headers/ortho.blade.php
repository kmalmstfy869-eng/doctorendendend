{{-- Orthopedics: هيدر كحلي بقطع مائل وشريط برتقالي، شارة عظمة، بيانات الاتصال بأيقونات --}}
<header class="rxo-head bq-rx-ortho">

    <i class="rxo-hbg-o"></i>
    <i class="rxo-hbg-n"></i>

    <div class="rxo-top">

        <span class="rxo-emblem">
            <svg viewBox="3.5 3 17 18" aria-hidden="true">
                <circle cx="12" cy="12.3" r="3.4" fill="#e8590c"/>
                <g fill="#14213d" stroke="#14213d" stroke-width=".5" stroke-linejoin="round">
                    <polygon transform="translate(10.6 10.6) rotate(-35)" points="-1.4,-7 1.4,-7 1.7,-3.2 2.9,-1.2 3,.6 1.4,1.6 0,1 -1.4,1.6 -3,.6 -2.9,-1.2 -1.7,-3.2"/>
                    <polygon transform="translate(13.6 13.7) rotate(-10)" points="-1.4,7 1.4,7 1.7,3.2 2.9,1.2 3,-.6 1.4,-1.6 0,-1 -1.4,-1.6 -3,-.6 -2.9,1.2 -1.7,3.2"/>
                </g>
                <circle cx="15.2" cy="10.4" r="1.7" fill="#fff" stroke="#14213d" stroke-width=".5"/>
            </svg>
        </span>

        <div class="rxo-id">
            @if (!blank($doctor?->clinic_name))
                <p class="rxo-clinic">{{ $doctor->clinic_name }}</p>
            @endif

            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>

            <p class="rxo-spec">{{ $doctor?->specialty?->title ?? 'جراحة العظام والمفاصل' }}</p>
        </div>

        <dl class="rxo-contact">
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

</header>
