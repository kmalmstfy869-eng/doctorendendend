{{-- Minimal Clean: جدول بلا حدود، خطوط شعرية فقط --}}
<div class="rxi-body">

    <div class="rxi-title">
        <span>روشتة طبية</span>
        <i></i>
        <span class="rxi-date">{{ $date }}</span>
    </div>

    <div class="rxi-meta">
        <span><small>المريض</small> <b>{{ $name ?: '..............................' }}</b></span>
        @if ($age)
            <span><small>السن</small> <b>{{ $age }} سنة</b></span>
        @endif
        @if ($next)
            <span><small>موعد الإعادة</small> <b>{{ $next }}</b></span>
        @endif
    </div>

    @if ($meds->isNotEmpty())
        <table class="rxi-table">
            <colgroup><col style="width:7mm"><col style="width:38mm"><col style="width:20mm"><col style="width:22mm"><col style="width:19mm"><col></colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxi-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxi-num">{{ $i + 1 }}</td>
                        <td class="rxi-drug">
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
        <section class="rxi-note">
            <b>ملاحظات الطبيب</b>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxi-sign"><i></i><span>توقيع الطبيب</span></div>

</div>
