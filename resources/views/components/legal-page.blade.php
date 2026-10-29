@props(['title', 'updated' => '2026-10-26'])

<section class="legal-page" dir="rtl">
    <header class="legal-head">
        <h1>{{ $title }}</h1>
        <p class="legal-updated">آخر تحديث: {{ $updated }}</p>
    </header>

    <nav class="legal-nav">
        <a href="{{ route('terms') }}" @class(['active' => request()->routeIs('terms')])>شروط الاستخدام</a>
        <a href="{{ route('privacy') }}" @class(['active' => request()->routeIs('privacy')])>سياسة الخصوصية</a>
    </nav>

    <div class="legal-body">{{ $slot }}</div>
</section>

<style>
    .legal-page{max-width:860px;margin:48px auto;padding:0 20px;line-height:2}
    .legal-head h1{font-size:2rem;font-weight:800;margin-bottom:6px}
    .legal-updated{opacity:.6;font-size:.85rem}
    .legal-nav{display:flex;gap:10px;margin:24px 0;flex-wrap:wrap}
    .legal-nav a{padding:8px 18px;border-radius:999px;border:1px solid rgba(128,128,128,.35);font-size:.9rem;text-decoration:none;color:inherit}
    .legal-nav a.active{background:#1d9a8a;color:#fff;border-color:#1d9a8a}
    .legal-body h2{font-size:1.2rem;font-weight:700;margin:32px 0 8px;color:#1d9a8a}
    .legal-body p{margin-bottom:10px;opacity:.9}
    .legal-body ul{margin:0 22px 12px;list-style:disc}
    .legal-body li{margin-bottom:4px;opacity:.9}
</style>
