@push('extra_style')
    <link rel="stylesheet" href="@assetv('css/home/pagination.css')">
@endpush

@extends('doctor.layouts.app_clinc')

@section('title', 'إعدادات الطباعة | ' . config('app.name'))

@section('content')
    @php
        use App\Support\PrescriptionTemplates as T;

        $current = T::resolve($doctor->prescription_template);
        $available = T::available();
        $groups = [
            'general' => 'تصميمات عامة',
            'specialty' => 'تصميمات التخصصات',
        ];
    @endphp

    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        <div class="mb-6 min-w-0">
            <h1 class="truncate text-xl font-bold sm:text-2xl">الروشتات</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                اختار شكل الروشتة اللي هتتطبع بيه في عيادتك. الصور دي أمثلة بشكل الطباعة الحقيقي.
            </p>
        </div>

        @foreach ($groups as $group => $title)
            @php
                $keys = array_values(array_filter($available, fn ($k) => T::ALL[$k]['group'] === $group));
            @endphp

            @if (count($keys))
                <h2 class="mb-3 mt-8 text-base font-bold first:mt-0">{{ $title }}</h2>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($keys as $key)
                        @php $t = T::ALL[$key]; @endphp

                        <article class="clinic-surface-card space-y-3 p-4"
                            style="{{ $key === $current ? 'border:2px solid ' . $t['accent'] : '' }}">

                            <a href="{{ asset('images/prescriptions/' . $key . '.webp') }}" target="_blank" rel="noopener"
                                class="block overflow-hidden rounded-lg border border-border/60 bg-white"
                                aria-label="معاينة {{ $t['ar'] }} بحجم كبير">
                                <img src="{{ asset('images/prescriptions/' . $key . '.webp') }}"
                                    alt="شكل روشتة {{ $t['ar'] }}" width="560" height="794" loading="lazy"
                                    class="block h-auto w-full">
                            </a>

                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="font-bold">{{ $t['label'] }}</h3>
                                    <p class="text-xs text-muted-foreground">{{ $t['ar'] }}</p>
                                </div>
                                @if ($key === $current)
                                    <span class="badge">التصميم الحالي</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ asset('images/prescriptions/' . $key . '.webp') }}" target="_blank"
                                    rel="noopener" class="btn btn-outline btn-sm">معاينة</a>

                                <form method="POST" action="{{ route('clinic.print-settings.update') }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="template" value="{{ $key }}">
                                    <button type="submit" class="btn btn-default btn-sm" @disabled($key === $current)>
                                        اختيار هذا التصميم
                                    </button>
                                </form>
                            </div>

                        </article>
                    @endforeach
                </div>
            @endif
        @endforeach

    </main>
@endsection
