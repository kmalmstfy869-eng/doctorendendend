@if ($rx->notes)
    <div class="bq-sheet-note">
        <b>ملاحظات الطبيب:</b>
        <span>{{ $rx->notes }}</span>
    </div>
@endif