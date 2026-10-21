{{-- Error code typography. The 2nd digit becomes a gradient "pulse" badge. --}}
@php
    $digits = preg_split('//u', (string) $code, -1, PREG_SPLIT_NO_EMPTY) ?: ['!'];
@endphp
<p class="error-page__code" dir="ltr">
    <span class="error-page__sr">رمز الخطأ {{ $code }}</span>
    @foreach ($digits as $i => $digit)
        @if ($i === 1)
            <span class="error-page__digit error-page__digit--badge" aria-hidden="true">
                @if ($digit === '0')
                    <svg viewBox="0 0 64 64" class="error-page__pulse"><path d="M6 33h14l5-11 7 22 6-16 4 5h16" fill="none" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @else
                    <span>{{ $digit }}</span>
                @endif
            </span>
        @else
            <span class="error-page__digit" aria-hidden="true">{{ $digit }}</span>
        @endif
    @endforeach
</p>
