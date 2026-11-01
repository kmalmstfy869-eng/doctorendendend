{{-- محتوى الشعار فقط (داخل svg بـ viewBox="0 0 24 24") --}}
<g fill="currentColor">
    {{-- صليب طبي --}}
    <path d="M6.3 3.6v4.4M4.1 5.8h4.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/>

    {{-- المشرط --}}
    <g transform="translate(12.6 12.2) rotate(45) scale(.82) translate(0 -.2)">
        {{-- الشفرة --}}
        <path d="M-.9 -2V-3C-.9 -6.5 -.4 -8.6 -.2 -10.3C2.3 -8 2.7 -5 1.9 -2Z"/>
        {{-- الرقبة --}}
        <path d="M-.9 -2H1.9L1.3 0H-.9Z"/>
        {{-- المقبض --}}
        <path d="M-1.1 .2H1.4L1.9 9.5Q1.9 10.6 .8 10.6H-.4Q-1.5 10.6 -1.5 9.5Z"/>
        @if (($grip ?? 'none') !== 'none')
            <path d="M-1.2 3.2H1.6M-1.3 5.2H1.7M-1.4 7.2H1.8" stroke="{{ $grip }}" stroke-width=".55" fill="none"/>
        @endif
    </g>

    {{-- خط الشق + غرز --}}
    <path d="M14.2 19.8L19.6 14.4" stroke="currentColor" stroke-width=".8" stroke-linecap="round" fill="none"/>
    <path d="M15 17.9l1.4 1.4M16.4 16.5l1.4 1.4M17.8 15.1l1.4 1.4" stroke="currentColor" stroke-width=".6" stroke-linecap="round" fill="none"/>
</g>
