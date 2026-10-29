@if ($meds->isNotEmpty())
    <table class="bq-sheet-table">
        <thead>
            <tr>
                <th class="bq-col-num">#</th>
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
                    <td class="bq-col-num">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $med['name'] ?? '' }}</strong>
                        @if (! empty($med['notes']))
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