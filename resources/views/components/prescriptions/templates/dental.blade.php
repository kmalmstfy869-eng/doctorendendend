{{-- Dental: صفوف أدوية على شكل بطاقات --}}
<div class="rxd-body">

    <div class="rxd-title">
        <span class="rxd-ti">@include('components.prescriptions.partials.icon', ['n' => 'tooth'])</span>
        <b>روشتة طبية</b>
        <i></i>
    </div>

    <section class="rxd-meta">
        <span class="rxd-m rxd-m-wide"><small>اسم المريض</small><b>{{ $name ?: '..............................' }}</b></span>
        <span class="rxd-m"><small>التاريخ</small><b>{{ $date }}</b></span>
        @if ($age)
            <span class="rxd-m"><small>السن</small><b>{{ $age }} سنة</b></span>
        @endif
        @if ($next)
            <span class="rxd-m"><small>موعد الإعادة</small><b>{{ $next }}</b></span>
        @endif
    </section>

    @if ($meds->isNotEmpty())
        <table class="rxd-table">
            <colgroup><col style="width:9mm"><col style="width:34mm"><col style="width:18mm"><col style="width:21mm"><col style="width:17mm"><col></colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxd-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxd-num"><span class="rxd-n">{{ $i + 1 }}</span></td>
                        <td class="rxd-drug">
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
        <section class="rxd-note">
            <b><span class="rxd-note-ico">@include('components.prescriptions.partials.icon', ['n' => 'clipboard'])</span>ملاحظات الطبيب</b>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxd-sign"><i></i><span>توقيع الطبيب</span></div>

</div>
