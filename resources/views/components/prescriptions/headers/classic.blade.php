<header class="bq-sheet-header">

    <div class="bq-sheet-strip"></div>

    <div class="bq-sheet-head-inner">

        @if (!blank($doctor?->clinic_name))
            <p class="bq-sheet-clinic">{{ $doctor->clinic_name }}</p>
        @endif

        <h1 class="bq-sheet-dr-name">
            <span>د. {{ $doctor?->user?->name ?? Auth::user()?->name ?? '' }}</span>
        </h1>

        @if (!blank($doctor?->specialty?->title))
            <p class="bq-sheet-spec">{{ $doctor->specialty->title }}</p>
        @endif

    </div>

    <div class="bq-sheet-contact">

        @if (!blank($doctor?->phone))
            <span>
                @include('components.prescriptions.partials.icon', ['n' => 'phone'])
                <span>{{ $doctor->phone }}</span>
            </span>
        @endif

        @if (!blank($doctor?->whatsapp))
            <span>
                @include('components.prescriptions.partials.icon', ['n' => 'whatsapp'])
                <span>{{ $doctor->whatsapp }}</span>
            </span>
        @endif

        @if (!blank($doctor?->address))
            <span>
                @include('components.prescriptions.partials.icon', ['n' => 'pin'])
                <span>{{ $doctor->address }}</span>
            </span>
        @endif

    </div>

</header>
