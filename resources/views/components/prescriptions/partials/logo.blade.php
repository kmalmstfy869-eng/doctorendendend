{{-- شعار الموقع. يحتاج $gid (id فريد للـ gradient) --}}
<svg viewBox="0 0 48 48" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#1f6fd6" />
            <stop offset="1" stop-color="#4ea4f2" />
        </linearGradient>
    </defs>
    <rect width="48" height="48" rx="11" fill="url(#{{ $gid }})" />
    <path d="M24 37 L11 25.5 C7.6 22.4 7.8 17.2 11.3 14.4 C14.6 11.8 19.4 12.4 22 15.6 L24 18 L26 15.6 C28.6 12.4 33.4 11.8 36.7 14.4 C40.2 17.2 40.4 22.4 37 25.5 Z" fill="#fff" />
    <path d="M13.5 23 H19.5 L22 18.5 L26 28 L28.5 23 H34.5" fill="none" stroke="#2b7de0" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
</svg>
