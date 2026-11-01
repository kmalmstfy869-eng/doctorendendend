{{-- General Surgery: علامة مائية، نموذج بيانات بشبكة، جدول أدوية، ملاحظات وتوقيع --}}
<div class="rxs-body">

<svg class="rxs-wm" viewBox="0 0 100 100" aria-hidden="true">
    <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="1.2"/>
    <circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width=".8" stroke-dasharray="2 3"/>
    <g transform="translate(50 50) scale(3.3) translate(-12 -12)">
        @include('components.prescriptions.partials.surgery-logo', ['grip' => 'none'])
    </g>
</svg>

    <div class="rxs-title">
        <i class="rxs-bar"></i>
        <span class="rxs-title-t">روشتة طبية</span>
        <i class="rxs-line"></i>
        <b class="rxs-rx">Rx</b>
    </div>

    <div class="rxs-meta">
        <div class="rxs-m rxs-m-wide">
            <small>اسم المريض</small>
            <b>{{ $name ?: '..............................' }}</b>
        </div>
        @if ($age)
            <div class="rxs-m">
                <small>السن</small>
                <b>{{ $age }} سنة</b>
            </div>
        @endif
        <div class="rxs-m">
            <small>التاريخ</small>
            <b>{{ $date }}</b>
        </div>
        @if ($next)
            <div class="rxs-m">
                <small>موعد الإعادة</small>
                <b>{{ $next }}</b>
            </div>
        @endif
    </div>

    @if ($meds->isNotEmpty())
        <table class="rxs-table">
            <colgroup>
                <col class="rxs-c1"><col class="rxs-c2"><col class="rxs-c3">
                <col class="rxs-c4"><col class="rxs-c5"><col>
            </colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th>العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td><span class="rxs-n">{{ $i + 1 }}</span></td>
                        <td class="rxs-drug">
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

    <div class="rxs-bottom">
        @if ($rx->notes)
            <section class="rxs-note">
                <b>ملاحظات الطبيب</b>
                <p>{{ $rx->notes }}</p>
            </section>
        @endif

        <section class="rxs-sign">
            <i></i>
            <span>توقيع الطبيب</span>
        </section>
    </div>

</div>
