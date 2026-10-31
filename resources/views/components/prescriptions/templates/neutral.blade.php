{{-- Specialty Neutral: عناوين بشريط جانبي، شرائح بيانات المريض، جدول مخطط --}}
<div class="rxu-body">

    <h2 class="rxu-title">روشتة طبية</h2>

    <div class="rxu-chips">
        <span class="rxu-chip rxu-chip-wide"><small>الاسم</small><b>{{ $name ?: '..............................' }}</b></span>
        <span class="rxu-chip"><small>التاريخ</small><b>{{ $date }}</b></span>
        @if ($age)
            <span class="rxu-chip"><small>السن</small><b>{{ $age }} سنة</b></span>
        @endif
        @if ($next)
            <span class="rxu-chip"><small>موعد الإعادة</small><b>{{ $next }}</b></span>
        @endif
    </div>

    @if ($meds->isNotEmpty())
        <table class="rxu-table">
            <colgroup><col style="width:8mm"><col style="width:37mm"><col style="width:20mm"><col style="width:22mm"><col style="width:19mm"><col></colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxu-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxu-num">{{ $i + 1 }}</td>
                        <td class="rxu-drug">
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
        <section class="rxu-note">
            <b>ملاحظات الطبيب</b>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxu-sign"><i></i><span>توقيع الطبيب</span></div>

</div>
