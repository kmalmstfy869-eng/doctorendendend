<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
<img src="{{ rtrim(config('app.url'), '/') }}/logo/favicon.png" width="56" height="56" alt="" style="display: block; margin: 0 auto 10px; border: 0; border-radius: 12px;">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
