@push('extra_style')
    <link rel="stylesheet" href="@assetv('css/home/pagination.css')">
    <link rel="stylesheet"
        href="{{ asset('css/doctor/clinic/print-settings.css') }}?v={{ filemtime(public_path('css/doctor/clinic/print-settings.css')) }}">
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
                اختار شكل الروشتة اللي هتتطبع بيه في عيادتك. اضغط على الصورة لمعاينة الروشتة كاملة.
            </p>
        </div>

        @foreach ($groups as $group => $title)
            @php
                $keys = array_values(array_filter($available, fn ($k) => T::ALL[$k]['group'] === $group));
            @endphp

            @if (count($keys))
                <h2 class="rx-sec-title">{{ $title }}</h2>

                <div class="rx-grid">
                    @foreach ($keys as $key)
                        @php
                            $t = T::ALL[$key];
                            $src = asset('images/prescriptions/' . $key . '.webp');
                            $isCurrent = $key === $current;
                        @endphp

                        <article class="clinic-surface-card rx-card {{ $isCurrent ? 'rx-card-current' : '' }}"
                            style="--rx-accent: {{ $t['accent'] }}">

                            <button type="button" class="rx-thumb" data-rx-open data-src="{{ $src }}"
                                data-key="{{ $key }}" data-label="{{ $t['label'] }} - {{ $t['ar'] }}"
                                data-current="{{ $isCurrent ? '1' : '0' }}" aria-label="معاينة {{ $t['ar'] }}">
                                <img src="{{ $src }}" alt="شكل روشتة {{ $t['ar'] }}" width="560" height="794"
                                    loading="lazy" decoding="async" draggable="false">
                            </button>

                            <div class="rx-info">
                                <div>
                                    <h3>{{ $t['label'] }}</h3>
                                    <p>{{ $t['ar'] }}</p>
                                </div>
                                @if ($isCurrent)
                                    <span class="badge">الحالي</span>
                                @endif
                            </div>

                            <div class="rx-actions">
                                <button type="button" class="btn btn-outline btn-sm" data-rx-open
                                    data-src="{{ $src }}" data-key="{{ $key }}"
                                    data-label="{{ $t['label'] }} - {{ $t['ar'] }}"
                                    data-current="{{ $isCurrent ? '1' : '0' }}">معاينة</button>

                                <form method="POST" action="{{ route('clinic.print-settings.update') }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="template" value="{{ $key }}">
                                    <button type="submit" class="btn btn-default btn-sm" @disabled($isCurrent)>
                                        اختيار
                                    </button>
                                </form>
                            </div>

                        </article>
                    @endforeach
                </div>
            @endif
        @endforeach

    </main>

    {{-- نافذة المعاينة: واحدة بس، بتتملي من الكارت اللي اتضغط --}}
    <dialog id="rx-preview-dialog" class="rx-dialog" aria-labelledby="rx-preview-title">
        <div class="rx-dialog-box">
            <header class="rx-dialog-head">
                <h3 id="rx-preview-title"></h3>
                <button type="button" class="rx-dialog-close" data-rx-close aria-label="إغلاق">&times;</button>
            </header>

            <div class="rx-dialog-body">
                <img id="rx-preview-img" alt="" decoding="async" draggable="false">
            </div>

            <footer class="rx-dialog-foot">
                <form method="POST" action="{{ route('clinic.print-settings.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="template" id="rx-preview-input" value="">
                    <button type="submit" class="btn btn-default btn-sm" id="rx-preview-choose">اختيار هذا التصميم</button>
                </form>
                <button type="button" class="btn btn-outline btn-sm" data-rx-close>إغلاق</button>
            </footer>
        </div>
    </dialog>

    <script src="{{ asset('js/clinic/print-settings.js') }}?v={{ filemtime(public_path('js/clinic/print-settings.js')) }}"
        defer></script>
@endsection
