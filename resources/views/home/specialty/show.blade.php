@extends('home.layout.app')

@php
    $name = $specialty->name;
    $desc = 'تعرف على أطباء ' . $name . ' المعتمدين في ' . config('app.name') . ' وقارن بينهم حسب المنطقة والسعر.';
    $canonical = route('specialties.show', $specialty->slug);
    $noindex = $doctors->total() === 0 || $isFiltered;
    $pageCanonical = (! $isFiltered && $doctors->currentPage() > 1)
        ? $canonical . '?page=' . $doctors->currentPage()
        : $canonical;
@endphp

@section('title', config('app.name') . ' | ' . $name)
@section('meta_description', $desc)
@push('jsonld')
@include('home.layout._jsonld', ['data' => \App\Support\JsonLd::page('specialties', [$name, route('specialties.show', $specialty->slug, false)])])
@endpush
@section('canonical', $pageCanonical)
@section('robots', $noindex ? 'noindex,follow' : 'index,follow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/public/specialty-page.css') }}?v={{ @filemtime(public_path('css/public/specialty-page.css')) ?: time() }}">
@endpush

@section('content')

    <x-home.hero.secondhero title="التخصصات الطبية" address="ابحث حسب المنطقه والسعر" contet1="أطباء"
        :content_continuation="$name" :note="$desc" />

    <section class="spx-filter-wrap">
        <div class="container">
            <form class="spx-filter-bar" id="specialtyFilterForm" action="{{ $canonical }}" method="GET" role="search">

                <label class="spx-field spx-field--search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" name="q" id="doctorSearch" maxlength="60" autocomplete="off"
                        value="{{ $q }}" placeholder="ابحث باسم الطبيب..." aria-label="بحث باسم الطبيب">
                </label>

                <label class="spx-field">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <select name="area" id="cityFilter" aria-label="المنطقة">
                        <option value="">كل المناطق</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}" @selected($areaId === $area->id)>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="spx-field">
                    <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
                    <select name="sort" id="sortDoctors" aria-label="الترتيب">
                        <option value="default">الترتيب الافتراضي</option>
                        <option value="price" @selected($sort === 'price')>الأقل سعرًا</option>
                    </select>
                </label>

                <button type="button" class="spx-clear" id="clearFilters">
                    <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                    مسح
                </button>

                <noscript><button type="submit" class="spx-clear">بحث</button></noscript>
            </form>

            <p class="spx-count" aria-live="polite">
                تم العثور على <strong id="resultCount">{{ $doctors->total() }}</strong> طبيب
            </p>
        </div>
    </section>

    <section class="doctors-section">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">
                        <i class="fa-solid fa-users"></i>
                        قائمة الأطباء
                    </span>
                    <h2>جميع الأطباء لتخصص {{ $name }}</h2>
                    <p>اختر الطبيب واطلع على ملفه والبيانات المتاحة.</p>
                </div>
            </div>

            <div id="doctorsResults" data-url="{{ $canonical }}">
                @include('home.doctors._grid')
            </div>

        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('js/specialty_filter.js') }}?v={{ @filemtime(public_path('js/specialty_filter.js')) ?: time() }}"></script>
    @endpush

@endsection
