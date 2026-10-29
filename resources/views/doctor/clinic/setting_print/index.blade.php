@push('extra_style')
    <link rel="stylesheet" href="@assetv('css/home/pagination.css')">
@endpush

@extends('doctor.layouts.app_clinc')

@section('title', 'إعدادات الطباعة | ' . config('app.name'))

@section('content')
    @php
        use App\Support\PrescriptionTemplates as T;
        $current = T::resolve($doctor->prescription_template);
    @endphp

    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        <div class="mb-6 min-w-0">
            <h1 class="truncate text-xl font-bold sm:text-2xl">الروشتات</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                اختار شكل الروشتة اللي هتتطبع بيه في عيادتك
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach (T::available() as $key)
                @php $t = T::ALL[$key]; @endphp

                <article class="clinic-surface-card p-4 space-y-3"
                    style="{{ $key === $current ? 'border:2px solid ' . $t['accent'] : '' }}">

                    <div class="rounded-lg border border-border/60 bg-white p-3" aria-hidden="true">
                        <div style="height:6px;border-radius:3px;background:{{ $t['accent'] }}"></div>
                        <div style="height:10px;width:55%;margin:10px auto 6px;border-radius:3px;background:{{ $t['accent'] }};opacity:.85"></div>
                        <div style="height:5px;width:75%;margin:0 auto 12px;border-radius:3px;background:#d1d5db"></div>
                        <div style="height:14px;border-radius:2px;background:{{ $t['accent'] }};opacity:.2"></div>
                        <div style="height:5px;margin-top:6px;border-radius:3px;background:#e5e7eb"></div>
                        <div style="height:5px;margin-top:6px;width:60%;border-radius:3px;background:#e5e7eb"></div>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="font-bold">{{ $t['label'] }}</h3>
                            <p class="text-xs text-muted-foreground">{{ $t['ar'] }}</p>
                        </div>
                        @if ($key === $current)
                            <span class="badge">التصميم الحالي</span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('clinic.print-settings.update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="template" value="{{ $key }}">
                        <button type="submit" class="btn btn-default btn-sm" @disabled($key === $current)>
                            اختيار هذا التصميم
                        </button>
                    </form>

                </article>
            @endforeach
        </div>

    </main>
@endsection