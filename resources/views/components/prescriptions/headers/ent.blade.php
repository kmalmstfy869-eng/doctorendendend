{{-- ENT: هيدر بتدرج نيلي وحافة مدورة، شارة أذن، بطاقة اتصال زجاجية --}}
<header class="rxe-head bq-rx-ent">

    <i class="rxe-bg"></i>

    <div class="rxe-top">

        <span class="rxe-emblem">
            <svg viewBox="5 2 16 21" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M7.5 11.5C7.5 6.5 10 3.5 13.5 3.5C17 3.5 19 6 19 9.2C19 12.2 17 13.3 16 15.2C15 17 15.6 19.5 13 20.5C11 21.3 9 20 9 17.8"/>
                <path d="M10.6 11.8C10.6 8.8 12 7.2 13.6 7.2C15.2 7.2 16 8.4 16 9.6C16 11.2 14.6 11.6 13.8 12.7C13.2 13.6 13.8 14.6 14.4 15.2"/>
            </svg>
        </span>

        <div class="rxe-id">
            @if (!blank($doctor?->clinic_name))
                <p class="rxe-clinic">{{ $doctor->clinic_name }}</p>
            @endif

            <h1>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</h1>

            <p class="rxe-spec"><i></i>{{ $doctor?->specialty?->title ?? 'أنف وأذن وحنجرة' }}</p>
        </div>

        <dl class="rxe-contact">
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
