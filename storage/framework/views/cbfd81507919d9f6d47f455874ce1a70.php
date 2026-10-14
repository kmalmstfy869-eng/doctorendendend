
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['visit']));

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

foreach (array_filter((['visit']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $rows = [
        ['الشكوى الرئيسية', $visit->complaint, false, true],
        ['الأعراض', $visit->symptoms, false, true],
        ['التشخيص', $visit->diagnosis, true, true],
        ['التحاليل المطلوبة', $visit->required_tests, false, false],
        ['الأشعة', $visit->required_radiology, false, false],
        ['ملاحظات الزيارة', $visit->notes, true, false],
        ['موعد المتابعة', $visit->next_visit_date_label, false, false],
    ];
?>

<div class="bq-print-only">

    <h2 class="bq-sheet-title"><span>تقرير زيارة طبية</span></h2>

    <div class="bq-sheet-meta">

        <span class="bq-sheet-meta-wide"><b>المريض:</b> <?php echo e($visit->display_name ?: '..............................'); ?></span>

        <?php if($visit->display_phone): ?>
            <span><b>الهاتف:</b> <?php echo e($visit->display_phone); ?></span>
        <?php endif; ?>

        <span><b>تاريخ الزيارة:</b> <?php echo e($visit->visit_date_label); ?></span>

    </div>

    <div class="bq-sheet-fields">

        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $full, $always]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(filled($value) || $always): ?>
                <div class="bq-sheet-field <?php echo e($full ? 'bq-sheet-field-full' : ''); ?>">
                    <p class="bq-sheet-field-label"><?php echo e($label); ?></p>
                    <p class="bq-sheet-field-text"><?php echo e(filled($value) ? $value : '—'); ?></p>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

</div>
<?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/components/doctor/clinic/visit-print.blade.php ENDPATH**/ ?>