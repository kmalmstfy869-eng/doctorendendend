{{-- ENT: علامة مائية أذن، شرائح بيانات المريض، جدول أدوية بصفوف منقطة، ملاحظات وتوقيع --}}
<div class="rxe-body">

    <svg class="rxe-wm" viewBox="0 0 100 100" aria-hidden="true">
        <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="1.2"/>
        <circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width=".8" stroke-dasharray="2 3"/>
        <g transform="translate(50 50) scale(3.3) translate(-13.2 -12.3)" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7.5 11.5C7.5 6.5 10 3.5 13.5 3.5C17 3.5 19 6 19 9.2C19 12.2 17 13.3 16 15.2C15 17 15.6 19.5 13 20.5C11 21.3 9 20 9 17.8"/>
            <path d="M10.6 11.8C10.6 8.8 12 7.2 13.6 7.2C15.2 7.2 16 8.4 16 9.6C16 11.2 14.6 11.6 13.8 12.7C13.2 13.6 13.8 14.6 14.4 15.2"/>
        </g>
    </svg>

    <div class="rxe-title">
        <span class="rxe-rx">Rx</span>
        <span class="rxe-title-t">روشتة طبية</span>
        <i></i>
    </div>

    <div class="rxe-meta">
        <div class="rxe-m rxe-m-wide">
            <span class="rxe-mi">@include('components.prescriptions.partials.icon', ['n' => 'user', 's' => 12])</span>
            <div><small>اسم المريض</small><b>{{ $name ?: '..............................' }}</b></div>
        </div>
        @if ($age)
            <div class="rxe-m">
                <span class="rxe-mi">@include('components.prescriptions.partials.icon', ['n' => 'cake', 's' => 12])</span>
                <div><small>السن</small><b>{{ $age }} سنة</b></div>
            </div>
        @endif
        <div class="rxe-m">
            <span class="rxe-mi">@include('components.prescriptions.partials.icon', ['n' => 'calendar', 's' => 12])</span>
            <div><small>التاريخ</small><b>{{ $date }}</b></div>
        </div>
        @if ($next)
            <div class="rxe-m">
                <span class="rxe-mi">@include('components.prescriptions.partials.icon', ['n' => 'refresh', 's' => 12])</span>
                <div><small>موعد الإعادة</small><b>{{ $next }}</b></div>
            </div>
        @endif
    </div>

    @if ($meds->isNotEmpty())
        <table class="rxe-table">
            <colgroup>
                <col class="rxe-c1"><col class="rxe-c2"><col class="rxe-c3">
                <col class="rxe-c4"><col class="rxe-c5"><col>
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
                        <td><span class="rxe-n">{{ $i + 1 }}</span></td>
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

    <div class="rxe-bottom">
        @if ($rx->notes)
            <section class="rxe-note">
                <b>ملاحظات الطبيب</b>
                <p>{{ $rx->notes }}</p>
            </section>
        @endif

        <section class="rxe-sign">
            <i></i>
            <span>توقيع الطبيب</span>
        </section>
    </div>

</div>
