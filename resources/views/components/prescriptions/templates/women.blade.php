{{-- Women & Obstetrics: عنوان بزخرفة ورقية، حقول بخط منقط، جدول وردي --}}
<div class="rxw-body">

    <div class="rxw-title">
        <i></i>
        <span class="rxw-leaf">@include('components.prescriptions.partials.icon', ['n' => 'leaf'])</span>
        <b>روشتة طبية</b>
        <span class="rxw-leaf rxw-leaf-flip">@include('components.prescriptions.partials.icon', ['n' => 'leaf'])</span>
        <i></i>
    </div>

    <section class="rxw-meta">
        <div class="rxw-f rxw-f-wide"><small>اسم المريضة</small><b>{{ $name ?: '..............................' }}</b></div>
        <div class="rxw-f"><small>التاريخ</small><b>{{ $date }}</b></div>
        @if ($age)
            <div class="rxw-f"><small>السن</small><b>{{ $age }} سنة</b></div>
        @endif
        @if ($next)
            <div class="rxw-f"><small>موعد الإعادة</small><b>{{ $next }}</b></div>
        @endif
    </section>

    @if ($meds->isNotEmpty())
        <table class="rxw-table">
            <colgroup><col style="width:9mm"><col style="width:34mm"><col style="width:18mm"><col style="width:21mm"><col style="width:17mm"><col></colgroup>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="rxw-th-name">العلاج</th>
                    <th>الجرعة</th>
                    <th>عدد المرات</th>
                    <th>المدة</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meds as $i => $med)
                    <tr>
                        <td class="rxw-num"><span class="rxw-n">{{ $i + 1 }}</span></td>
                        <td class="rxw-drug">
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
        <section class="rxw-note">
            <b><span class="rxw-note-ico">@include('components.prescriptions.partials.icon', ['n' => 'leaf'])</span>ملاحظات الطبيب</b>
            <p>{{ $rx->notes }}</p>
        </section>
    @endif

    <div class="rxw-sign"><i></i><span>توقيع الطبيب</span></div>

</div>
