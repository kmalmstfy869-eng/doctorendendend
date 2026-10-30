{{-- Clinical Structured: نموذج بحدود واضحة، يتقرا أبيض وأسود --}}
<div class="rxc-body">

    <div class="rxc-title">
        <span class="rxc-rx">Rx</span>
        <span class="rxc-title-t">روشتة طبية</span>
        <i></i>
    </div>

    <table class="rxc-form">
        <tr>
            <th>الاسم</th>
            <td colspan="3">{{ $name ?: '..............................' }}</td>
        </tr>
        <tr>
            <th>التاريخ</th>
            @if ($age)
                <td>{{ $date }}</td>
                <th>السن</th>
                <td>{{ $age }} سنة</td>
            @endif
            @if (!$age)
                <td colspan="3">{{ $date }}</td>
            @endif
        </tr>
        @if ($next)
            <tr>
                <th>موعد الإعادة</th>
                <td colspan="3">{{ $next }}</td>
            </tr>
        @endif
    </table>

    @if ($meds->isNotEmpty())
        <table class="rxc-table">
            <colgroup>
                <col style="width:8mm"><col style="width:36mm"><col style="width:19mm">
                <col style="width:21mm"><col style="width:17mm"><col>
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
                        <td class="rxc-num">{{ $i + 1 }}</td>
                        <td class="rxc-drug">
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

    <div class="rxc-bottom">
        @if ($rx->notes)
            <section class="rxc-box rxc-note">
                <b class="rxc-tab">ملاحظات الطبيب</b>
                <p>{{ $rx->notes }}</p>
            </section>
        @endif

        <section class="rxc-box rxc-sign">
            <b class="rxc-tab">التوقيع / الختم</b>
        </section>
    </div>

</div>
