{{-- Eye Care: بيانات المريض بأعمدة بحد علوي ملون، جدول نيلي --}}
<div class="rxy-body">

    <div class="rxy-title">
        <span class="rxy-ti">@include('components.prescriptions.partials.icon', ['n' => 'eye'])</span>
        <b>روشتة طبية</b>
        <i></i>
        <span class="rxy-date">{{ $date }}</span>
    </div>

    <section class="rxy-meta">
        <div class="rxy-m rxy-m-wide"><small>اسم المريض</small><b>{{ $name ?: '..............................' }}</b></div>
        @if ($age)
            <div class="rxy-m"><small>السن</small><b>{{ $age }} سنة</b></div>
        @endif
        @if ($next)
            <div class="rxy-m"><small>موعد الإعادة</small><b>{{ $next }}</b></div>
        @endif
    </section>

    @if ($meds->isNotEmpty())
        <table class="rxy-table">
            <colgroup><col style="width:8mm"><col style="width:36mm"><col style="width:19mm"><col style="width:21mm"><col style="width:17mm"><col></colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxy-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxy-num">{{ $i + 1 }}</td>
                        <td class="rxy-drug">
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
        <section class="rxy-note">
            <b><span class="rxy-note-ico">@include('components.prescriptions.partials.icon', ['n' => 'clipboard'])</span>ملاحظات الطبيب</b>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxy-sign"><i></i><span>توقيع الطبيب</span></div>

</div>
