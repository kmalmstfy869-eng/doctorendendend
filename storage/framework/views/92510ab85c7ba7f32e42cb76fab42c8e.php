
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'rx',
    'name' => null,
    'phone' => null,
    'age' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'rx',
    'name' => null,
    'phone' => null,
    'age' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $meds = collect($rx->medications ?? []);
    $date = $rx->prescription_date?->format('Y/m/d');
    $next = $rx->next_visit_date?->format('Y/m/d');
?>

<div class="bq-print-only">

    <h2 class="bq-sheet-title"><span>روشتة طبية</span></h2>

    <div class="bq-sheet-meta">

        <span class="bq-sheet-meta-wide"><b>الاسم:</b> <?php echo e($name ?: '..............................'); ?></span>

        <?php if($age): ?>
            <span><b>السن:</b> <?php echo e($age); ?> سنة</span>
        <?php endif; ?>

        <span><b>التاريخ:</b> <?php echo e($date); ?></span>

        <?php if($next): ?>
            <span><b>موعد الإعادة:</b> <?php echo e($next); ?></span>
        <?php endif; ?>

    </div>

    <?php if($meds->isNotEmpty()): ?>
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
                <?php $__currentLoopData = $meds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="bq-col-num"><?php echo e($i + 1); ?></td>
                        <td>
                            <strong><?php echo e($med['name'] ?? ''); ?></strong>
                            <?php if(! empty($med['notes'])): ?>
                                <small><?php echo e($med['notes']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($med['dose'] ?? '—'); ?></td>
                        <td><?php echo e($med['frequency'] ?? '—'); ?></td>
                        <td><?php echo e($med['duration'] ?? '—'); ?></td>
                        <td><?php echo e($med['timing'] ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if($rx->notes): ?>
        <div class="bq-sheet-note">
            <b>ملاحظات الطبيب:</b>
            <span><?php echo e($rx->notes); ?></span>
        </div>
    <?php endif; ?>

</div>
<?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/components/doctor/clinic/prescription-print.blade.php ENDPATH**/ ?>