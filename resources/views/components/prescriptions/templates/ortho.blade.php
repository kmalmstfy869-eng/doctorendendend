{{-- Orthopedics: علامة مائية، بطاقة بيانات المريض، جدول أدوية، ملاحظات وتوقيع --}}
<div class="rxo-body">

    <svg class="rxo-wm" viewBox="0 0 100 100" aria-hidden="true">
        <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="1.2"/>
        <circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width=".8" stroke-dasharray="2 3"/>
        <g transform="translate(3 -0.4) scale(4.2)">
            <circle cx="12" cy="12.3" r="3.4" fill="currentColor" fill-opacity=".45"/>
            <g fill="currentColor" stroke="currentColor" stroke-width=".5" stroke-linejoin="round">
                <polygon transform="translate(10.6 10.6) rotate(-35)" points="-1.4,-7 1.4,-7 1.7,-3.2 2.9,-1.2 3,.6 1.4,1.6 0,1 -1.4,1.6 -3,.6 -2.9,-1.2 -1.7,-3.2"/>
                <polygon transform="translate(13.6 13.7) rotate(-10)" points="-1.4,7 1.4,7 1.7,3.2 2.9,1.2 3,-.6 1.4,-1.6 0,-1 -1.4,-1.6 -3,-.6 -2.9,1.2 -1.7,3.2"/>
            </g>
            <circle cx="15.2" cy="10.4" r="1.7" fill="#fff" stroke="currentColor" stroke-width=".5"/>
        </g>
    </svg>

    <div class="rxo-title">
        <span class="rxo-rx">Rx</span>
        <span class="rxo-title-t">روشتة طبية</span>
        <i></i>
    </div>

    <div class="rxo-meta">
        <div class="rxo-m rxo-m-wide">
            <span class="rxo-mi">@include('components.prescriptions.partials.icon', ['n' => 'user', 's' => 12])</span>
            <div><small>اسم المريض</small><b>{{ $name ?: '..............................' }}</b></div>
        </div>
        @if ($age)
            <div class="rxo-m">
                <span class="rxo-mi">@include('components.prescriptions.partials.icon', ['n' => 'cake', 's' => 12])</span>
                <div><small>السن</small><b>{{ $age }} سنة</b></div>
            </div>
        @endif
        <div class="rxo-m">
            <span class="rxo-mi">@include('components.prescriptions.partials.icon', ['n' => 'calendar', 's' => 12])</span>
            <div><small>التاريخ</small><b>{{ $date }}</b></div>
        </div>
        @if ($next)
            <div class="rxo-m">
                <span class="rxo-mi">@include('components.prescriptions.partials.icon', ['n' => 'refresh', 's' => 12])</span>
                <div><small>موعد الإعادة</small><b>{{ $next }}</b></div>
            </div>
        @endif
    </div>

    @if ($meds->isNotEmpty())
        <table class="rxo-table">
            <colgroup>
                <col class="rxo-c1"><col class="rxo-c2"><col class="rxo-c3">
                <col class="rxo-c4"><col class="rxo-c5"><col>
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
                        <td><span class="rxo-n">{{ $i + 1 }}</span></td>
                        <td class="rxo-drug">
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

    <div class="rxo-bottom">
        @if ($rx->notes)
            <section class="rxo-note">
                <b>ملاحظات الطبيب</b>
                <p>{{ $rx->notes }}</p>
            </section>
        @endif

        <section class="rxo-sign">
            <i></i>
            <span>توقيع الطبيب</span>
        </section>
    </div>

</div>
