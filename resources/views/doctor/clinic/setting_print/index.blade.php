@push('extra_style')
    <link rel="stylesheet" href="@assetv('css/home/pagination.css')">
@endpush

@extends('doctor.layouts.app_clinc')

@section('title', 'إعدادات الطباعة | ' . config('app.name'))

@section('content')
    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">
                <h1 class="truncate text-xl font-bold sm:text-2xl">الروشتات</h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    <span id="patients-count"></span>
                    كل اشكال الروشتات الذي يمكنك اختيارها لعيادتك
                </p>
            </div>
        </div>
    </main>

    <x-home.banner.no_results logo="fa-solid fa-file-prescription" title="خيارات طباعة الروشتات قريبًا"
        content="نعمل حاليًا على إضافة أكثر من تصميم احترافي لطباعة الروشتات، لتتمكن من اختيار الشكل المناسب لك." />

@endsection
