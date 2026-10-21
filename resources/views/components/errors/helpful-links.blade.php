@props(['title' => 'قد تكون مهتمًا بـ'])
@php
    $links = (array) config('error-pages.links', [
        ['label' => 'الصفحة الرئيسية', 'url' => url('/'), 'icon' => 'home'],
    ]);
@endphp
@if (count($links))
<nav class="error-links" aria-labelledby="error-links-title">
    <h2 class="error-links__title" id="error-links-title"><span>{{ $title }}</span></h2>
    <ul class="error-links__list">
        @foreach ($links as $link)
            <li class="error-links__item">
                <a href="{{ $link['url'] ?? url('/') }}" class="error-links__link">
                    <span class="error-links__icon"><x-errors.icon :name="$link['icon'] ?? 'arrow'" /></span>
                    <span class="error-links__label">{{ $link['label'] ?? '' }} <x-errors.icon name="arrow" class="error-links__arrow" /></span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
@endif
