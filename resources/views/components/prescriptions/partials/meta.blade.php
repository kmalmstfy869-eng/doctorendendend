<div class="bq-sheet-meta">

    <span class="bq-sheet-meta-wide"><b>الاسم:</b> {{ $name ?: '..............................' }}</span>

    @if ($age)
        <span><b>السن:</b> {{ $age }} سنة</span>
    @endif

    <span><b>التاريخ:</b> {{ $date }}</span>

    @if ($next)
        <span><b>موعد الإعادة:</b> {{ $next }}</span>
    @endif

</div>