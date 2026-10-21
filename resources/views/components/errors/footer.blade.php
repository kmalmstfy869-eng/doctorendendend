@php
    $errorBrand = config('error-pages.brand') ?: config('app.name', 'Laravel');
@endphp
<footer class="error-page__footer">
    <span class="error-page__footer-line" aria-hidden="true"></span>
    <p>
        <x-errors.icon name="heart" class="error-page__footer-heart" />
        {{ config('error-pages.footer_text', 'دائمًا في خدمتك') }}
        <span class="error-page__footer-sep" aria-hidden="true">·</span>
        <span dir="auto">{{ $errorBrand }}</span> © {{ date('Y') }}
    </p>
    <span class="error-page__footer-line" aria-hidden="true"></span>
</footer>
