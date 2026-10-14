
<?php if($visits->isNotEmpty()): ?>

    <div class="space-y-3">

        <?php $__currentLoopData = $visits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="clinic-surface-card bq-visit-card" data-print-target="visit-<?php echo e($visit->id); ?>">

                
                <div class="bq-screen-only">

                    
                    <div
                        class="flex flex-col gap-4 border-b border-border/60 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">

                        <div class="flex min-w-0 items-center gap-3">

                            <div
                                class="bq-visit-icon grid size-11 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                                <i data-lucide="stethoscope" class="size-5"></i>
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <?php if($visit->patient_id): ?>
                                        <a href="<?php echo e(route('clinic.patients.show', $visit->patient_id)); ?>"
                                            class="font-bold hover:underline">
                                            <?php echo e($visit->display_name); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="font-bold"><?php echo e($visit->display_name); ?></span>
                                        <span class="badge" style="background: #e8f1ff; color: #2563eb;">
                                            غير مسجل
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <h3 class="bq-visit-title mt-0.5 text-sm text-muted-foreground">
                                    <?php echo e($visit->diagnosis ?: 'بدون تشخيص'); ?>

                                </h3>

                                <div class="mt-1 flex flex-wrap items-center gap-2">
                                    <span class="badge badge-muted"><?php echo e($visit->visit_date_label); ?></span>

                                    <?php if($visit->display_phone): ?>
                                        <span
                                            class="text-xs text-muted-foreground tabular-nums"><?php echo e($visit->display_phone); ?></span>
                                    <?php endif; ?>
                                </div>

                            </div>

                        </div>


                        <div class="bq-no-print flex shrink-0 flex-wrap items-center gap-2">

                            <button type="button" class="btn btn-default btn-sm"
                                @click="openEdit(<?php echo \Illuminate\Support\Js::from($visit->editPayload())->toHtml() ?>)">
                                <i data-lucide="pencil" class="size-4"></i>
                                تعديل الزيارة
                            </button>

                            <button type="button" class="btn btn-outline btn-sm"
                                data-print-trigger="visit-<?php echo e($visit->id); ?>" data-print-mode="visit">
                                <i data-lucide="printer" class="size-4"></i>
                                طباعة الزيارة
                            </button>

                            <form method="POST" action="<?php echo e(route('clinic.visit.destroy', $visit)); ?>"
                                onsubmit="return confirm('حذف هذه الزيارة نهائيًا؟')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-outline btn-sm">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                    حذف
                                </button>
                            </form>

                        </div>

                    </div>


                    
                    <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5">

                        <div class="bq-visit-field rounded-xl bg-muted/40 p-3">
                            <p class="text-xs text-muted-foreground">الشكوى</p>
                            <p class="bq-visit-text mt-1 text-sm font-medium"><?php echo e($visit->complaint ?: '—'); ?></p>
                        </div>

                        <div class="bq-visit-field rounded-xl bg-muted/40 p-3">
                            <p class="text-xs text-muted-foreground">الأعراض</p>
                            <p class="bq-visit-text mt-1 text-sm font-medium"><?php echo e($visit->symptoms ?: '—'); ?></p>
                        </div>

                        <?php if($visit->required_tests): ?>
                            <div class="bq-visit-field rounded-xl bg-muted/40 p-3">
                                <p class="text-xs text-muted-foreground">التحاليل المطلوبة</p>
                                <p class="bq-visit-text mt-1 text-sm font-medium"><?php echo e($visit->required_tests); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if($visit->required_radiology): ?>
                            <div class="bq-visit-field rounded-xl bg-muted/40 p-3">
                                <p class="text-xs text-muted-foreground">الأشعة</p>
                                <p class="bq-visit-text mt-1 text-sm font-medium"><?php echo e($visit->required_radiology); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if($visit->notes): ?>
                            <div class="bq-visit-field rounded-xl bg-muted/40 p-3 sm:col-span-2">
                                <p class="text-xs text-muted-foreground">ملاحظات الزيارة</p>
                                <p class="bq-visit-text mt-1 text-sm font-medium"><?php echo e($visit->notes); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if($visit->next_visit_date_label): ?>
                            <div class="bq-visit-field rounded-xl bg-muted/40 p-3">
                                <p class="text-xs text-muted-foreground">موعد المتابعة</p>
                                <p class="mt-1 text-sm font-medium"><?php echo e($visit->next_visit_date_label); ?></p>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>

                
                <?php if (isset($component)) { $__componentOriginal783036980d1b4f54e9b169a5af064d59 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal783036980d1b4f54e9b169a5af064d59 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.visit-print','data' => ['visit' => $visit]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.visit-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['visit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($visit)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal783036980d1b4f54e9b169a5af064d59)): ?>
<?php $attributes = $__attributesOriginal783036980d1b4f54e9b169a5af064d59; ?>
<?php unset($__attributesOriginal783036980d1b4f54e9b169a5af064d59); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal783036980d1b4f54e9b169a5af064d59)): ?>
<?php $component = $__componentOriginal783036980d1b4f54e9b169a5af064d59; ?>
<?php unset($__componentOriginal783036980d1b4f54e9b169a5af064d59); ?>
<?php endif; ?>

            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
<?php else: ?>
    <div class="clinic-surface-card p-6">
        <?php if(request('search')): ?>
            <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-solid fa-stethoscope','title' => 'لا توجد نتائج مطابقة للبحث','content' => 'جرّب اسمًا أو رقم هاتف مختلف.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-solid fa-stethoscope','title' => 'لا توجد نتائج مطابقة للبحث','content' => 'جرّب اسمًا أو رقم هاتف مختلف.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f)): ?>
<?php $attributes = $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f; ?>
<?php unset($__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0b5ccf9b11eebc2718e227842e6d306f)): ?>
<?php $component = $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f; ?>
<?php unset($__componentOriginal0b5ccf9b11eebc2718e227842e6d306f); ?>
<?php endif; ?>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-solid fa-stethoscope','title' => 'لا توجد زيارات بعد','content' => 'لم يتم تسجيل أي زيارات حتى الآن.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-solid fa-stethoscope','title' => 'لا توجد زيارات بعد','content' => 'لم يتم تسجيل أي زيارات حتى الآن.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f)): ?>
<?php $attributes = $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f; ?>
<?php unset($__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0b5ccf9b11eebc2718e227842e6d306f)): ?>
<?php $component = $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f; ?>
<?php unset($__componentOriginal0b5ccf9b11eebc2718e227842e6d306f); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/visits/_list.blade.php ENDPATH**/ ?>