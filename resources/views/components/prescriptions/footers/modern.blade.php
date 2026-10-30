<footer class="bq-sheet-footer rxm-foot bq-rx-modern">

    <svg class="rxm-wave" viewBox="0 0 148 30" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 9 C32 1 62 17 104 8 S140 3 148 6 V30 H0 Z" fill="#dbe8fb" />
        <path d="M0 13 C30 6 60 20 100 13 S138 7 148 10 V30 H0 Z" fill="#0c2d6b" />
        <path d="M0 13 C30 6 60 20 100 13 S138 7 148 10" fill="none" stroke="#17b8a6" stroke-width=".8" />
        <rect y="23" width="148" height="7" fill="#071d49" />
    </svg>

    <div class="rxm-foot-in">
        <div class="rxm-foot-brand">
            <span class="rxm-logo">@include('components.prescriptions.partials.logo', ['gid' => 'rxm-logo-f'])</span>
            <div class="rxm-brand-name">
                <b>BinaTabib</b>
                <strong>{{ config('app.name') }}</strong>
            </div>
        </div>
        <i class="rxm-foot-div"></i>
        <p>صحتك .. أولويتنا</p>
    </div>

    <div class="rxm-foot-strip"><span>شركة MK</span></div>

</footer>
