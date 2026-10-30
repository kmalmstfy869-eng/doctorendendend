{{-- Executive Elegant: نموذج مراسلات راقي، جدول بخطوط ذهبية، خانة ختم وتوقيع --}}
<div class="rxe-body">

    <div class="rxe-title">
        <i></i>
        <span class="rxe-rxmark">Rx</span>
        <span class="rxe-title-t">روشتة طبية</span>
        <i></i>
    </div>

    <section class="rxe-meta">
        <div class="rxe-row">
            <div class="rxe-f rxe-f-wide"><small>اسم المريض</small><b>{{ $name ?: '..............................' }}</b></div>
            <div class="rxe-f"><small>التاريخ</small><b>{{ $date }}</b></div>
        </div>

        @if ($age || $next)
            <div class="rxe-row">
                @if ($age)
                    <div class="rxe-f"><small>السن</small><b>{{ $age }} سنة</b></div>
                @endif
                @if ($next)
                    <div class="rxe-f"><small>موعد الإعادة</small><b>{{ $next }}</b></div>
                @endif
            </div>
        @endif
    </section>

    @if ($meds->isNotEmpty())
        <table class="rxe-table">
            <colgroup>
                <col style="width:8mm"><col style="width:37mm"><col style="width:20mm">
                <col style="width:22mm"><col style="width:19mm"><col>
            </colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxe-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxe-num">{{ $i + 1 }}</td>
                        <td class="rxe-drug">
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
        <section class="rxe-note">
            <small>ملاحظات الطبيب</small>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxe-sign-row">
        <div class="rxe-sign">
            <i class="rxe-sign-line"></i>
            <span>توقيع الطبيب</span>
        </div>
        <div class="rxe-stamp"><span>الختم</span></div>
    </div>

</div>
