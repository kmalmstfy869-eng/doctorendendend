{{-- Modern Blue: عنوان بنبض قلب، بطاقة بيانات المريض، جدول بأيقونات --}}
<div class="rxm-body">

    <div class="rxm-title">
        <svg class="rxm-ecg" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 5 H58 L62 5 L65 1 L69 9 L72 5 H100" fill="none" stroke="currentColor" stroke-width="1.2" vector-effect="non-scaling-stroke" />
        </svg>
        <span class="rxm-pill">
            <span class="rxm-pill-ico">@include('components.prescriptions.partials.icon', ['n' => 'rx'])</span>
            روشتة طبية
        </span>
        <svg class="rxm-ecg rxm-ecg-flip" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 5 H58 L62 5 L65 1 L69 9 L72 5 H100" fill="none" stroke="currentColor" stroke-width="1.2" vector-effect="non-scaling-stroke" />
        </svg>
    </div>

    <section class="rxm-meta">
        <div class="rxm-meta-name">
            <span class="rxm-ico rxm-ico-solid">@include('components.prescriptions.partials.icon', ['n' => 'user'])</span>
            <div>
                <small>اسم المريض</small>
                <b>{{ $name ?: '..............................' }}</b>
            </div>
        </div>

        <div class="rxm-meta-row">
            <div class="rxm-cell">
                <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'calendar'])</span>
                <div>
                    <small>التاريخ</small>
                    <b>{{ $date }}</b>
                </div>
            </div>

            @if ($age)
                <div class="rxm-cell">
                    <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'cake'])</span>
                    <div>
                        <small>السن</small>
                        <b>{{ $age }} سنة</b>
                    </div>
                </div>
            @endif

            @if ($next)
                <div class="rxm-cell">
                    <span class="rxm-ico">@include('components.prescriptions.partials.icon', ['n' => 'refresh'])</span>
                    <div>
                        <small>موعد الإعادة</small>
                        <b>{{ $next }}</b>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if ($meds->isNotEmpty())
        <table class="rxm-table">
            <colgroup>
                <col style="width:8mm"><col style="width:34mm"><col style="width:18mm">
                <col style="width:21mm"><col style="width:17mm"><col>
            </colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxm-th-name"><span class="rxm-thi">@include('components.prescriptions.partials.icon', ['n' => 'pill'])</span>العلاج</th>
                    <th><span class="rxm-thi">@include('components.prescriptions.partials.icon', ['n' => 'drop'])</span>الجرعة</th>
                    <th><span class="rxm-thi">@include('components.prescriptions.partials.icon', ['n' => 'clock'])</span>عدد المرات</th>
                    <th><span class="rxm-thi">@include('components.prescriptions.partials.icon', ['n' => 'calendar'])</span>المدة</th>
                    <th><span class="rxm-thi">@include('components.prescriptions.partials.icon', ['n' => 'sun'])</span>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxm-num">{{ $i + 1 }}</td>
                        <td class="rxm-drug">
                            <strong>{{ $med['name'] ?? '' }}</strong>
                            @if (!empty($med['notes']))
                                <small>{{ $med['notes'] }}</small>
                            @endif
                        </td>
                        <td>{{ $med['dose'] ?? '—' }}</td>
                        <td>{{ $med['frequency'] ?? '—' }}</td>
                        <td>{{ $med['duration'] ?? '—' }}</td>
                        <td>{{ $med['timing'] ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($rx->notes)
        <section class="rxm-note">
            <div class="rxm-note-head">
                <span class="rxm-ico rxm-ico-solid">@include('components.prescriptions.partials.icon', ['n' => 'clipboard'])</span>
                <b>ملاحظات الطبيب</b>
            </div>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxm-sign-row">
        <span class="rxm-wish">مع تمنياتنا لك بالشفاء العاجل</span>
        <div class="rxm-sign">
            <i class="rxm-sign-line"></i>
            <span class="rxm-sign-label">
                <span class="rxm-sign-ico">@include('components.prescriptions.partials.icon', ['n' => 'pen'])</span>
                توقيع الطبيب
            </span>
        </div>
    </div>

</div>
