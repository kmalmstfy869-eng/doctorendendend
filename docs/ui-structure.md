# هيكل وملف تصميم الواجهات (UI Structure & Guidelines)

دليل المطور للواجهات في مشروع دليل الأطباء Laravel.

---

## 1. هيكل الملفات المنظم (`public/css/` & `public/js/`)

```text
public/css/
  ├── core/                     # المتغيرات الأساسية وقواعد إعادة الضبط والخطوط
  │     ├── variables.css       # Design Tokens (الألوان، المسافات، الظلال، الحاويات، ودعم Dark Mode)
  │     ├── reset.css           # قواعد الحماية من الكسر الأفقي وتأمين اللمس ومطاطية النصوص
  │     ├── typography.css      # أحجام الخطوط السلسة (clamp) ومحاذاة RTL
  │     └── utilities.css       # فئات المساعدة السريعة (Flexbox, Grid, Gaps, Visibility)
  ├── components/               # مكونات الواجهة الموحدة والمشتركة
  │     ├── buttons.css         # الأزرار (.btn, .btn-primary, .btn-secondary, ...)
  │     ├── cards.css           # الكروت والأسطح (.card, .surface-card, ...)
  │     ├── forms.css           # حقول الإدخال والـ Labels وحالات الفوكس
  │     ├── tables.css          # الجداول وتحويلها لكروت منظمة على الهواتف
  │     ├── badges.css          # شارات الحالة والتصنيفات
  │     ├── empty-state.css     # حالة عدم وجود بيانات (.empty-state)
  │     └── gallery.css         # إطار صور العيادة والمودال المستقل (.gl-)
  ├── layouts/                  # تنسيقات الهياكل المشتركة
  │     ├── public-layout.css   # الهيدر والنافبار والفوتر للموقع العام
  │     ├── public-nav.css
  │     ├── doctor-dashboard.css
  │     └── admin-dashboard.css
  └── pages/                    # ستايلات مستقلة تُحمّل لكل صفحة حسب الحاجة فقط
        ├── public/             # صفحات الموقع العام (faq.css, contact.css, job-form.css, ...)
        ├── doctor/             # صفحات الطبيب (subscription.css, stats.css, help.css, ...)
        └── admin/              # صفحات لوحة الأدمن (job-details.css, finance.css, plans.css, ...)

public/js/
  ├── core/                     # أساسيات التنقل والجداول
  │     ├── admin-nav.js
  │     ├── public-nav.js
  │     └── table-cards.js
  └── components/
        └── gallery.js          # معرض الصور ومكبر Lightbox الخفيف والمستقل تماماً
```

---

## 2. باليت الألوان ونظام الـ Design Tokens

- **الخط**: `Cairo`، مع تباعد منطقي يعتمد على مضاعفات الـ 4px (`--space-1` إلى `--space-16`).
- **الألوان الأساسية**:
  - خلفية الصفحة: `--bg-page: #f8fafc` (نهاري) / `#0b1120` (ليلي)
  - لون السطح والكروت: `--bg-surface: #ffffff` (نهاري) / `#131d31` (ليلي)
  - البراند الطبي الهادئ: `--color-primary: #0284c7` (أزرق سماوي طبي ناصع)
  - اللون السريري الإضافي: `--color-teal: #0d9488`
  - النجاح: `--color-success: #16a34a`
  - الخطر: `--color-danger: #dc2626`
  - التنبيه: `--color-warning: #ea580c`
- **الحماية اللمسية**: حد أدنى لمنطقة اللمس 44px (`--touch-min`).

---

## 3. كيفية استدعاء ستايل أو سكريبت في أي صفحة جديدة (Best Practice)

عند إضافة صفحة Blade جديدة، لا تضع الستايلات الخاصة بها في الـ Layout العام، بل استخدم الـ stacks المنظمة:

```blade
@extends('home.layout.app') {{-- أو admin.layout.app أو doctor.layouts.app --}}

@section('title', 'عنوان الصفحة')

{{-- استدعاء ملف الـ CSS الخاص بالصفحة فقط --}}
@push('extra_style')
    <link rel="stylesheet" href="{{ asset('css/pages/public/example.css') }}?v={{ @filemtime(public_path('css/pages/public/example.css')) ?: time() }}">
@endpush

@section('content')
    <div class="container">
        ...
    </div>
@endsection

{{-- استدعاء سكريبتات الصفحة الخاصة فقط إن وجدت --}}
@push('extra_scripts')
    <script src="{{ asset('js/pages/example.js') }}"></script>
@endpush
```

---

## 4. مكون معرض الصور (Lightbox Gallery)

- استدعاء المعرض لأي مجموعة صور يتم ببساطة بإضافة data attribute:
  ```html
  <div class="clinic-image-frame" data-gallery="clinic-10" data-image="/path/to/image.jpg">
      <img src="/path/to/image.jpg" alt="صورة العيادة" loading="lazy">
  </div>
  ```
- المكون يتعامل تلقائياً مع فتح الصورة الكبيرة، والتنقل بالأسهم والسوايب باللمس، والعداد (1/N)، ومفتاح `Escape`.
- المكون معزول تماماً تحت البادئة `.gl-` ولا يتداخل مع أي مودال وظيفي في المشروع.
