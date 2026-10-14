
<?php if($prescriptions->isNotEmpty()): ?>

    <div class="space-y-3">

        <?php $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $meds = collect($rx->medications ?? []); ?>

            <article class="clinic-surface-card p-4 sm:p-5" data-print-target="rx-<?php echo e($rx->id); ?>">

                
                <div class="bq-screen-only">

                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <?php if($rx->patient_id): ?>
                                    <a href="<?php echo e(route('clinic.patients.show', $rx->patient_id)); ?>"
                                        class="font-bold hover:underline">
                                        <?php echo e($rx->display_name); ?>

                                    </a>
                                <?php else: ?>
                                    <span class="font-bold"><?php echo e($rx->display_name); ?></span>
                                    <span class="badge" style="background: #e8f1ff; color: #2563eb;">
                                        غير مسجل
                                    </span>
                                <?php endif; ?>



                            </div>

                            <p class="mt-1 text-xs text-muted-foreground">
                                <?php echo e($rx->prescription_date_label); ?>

                                <?php if($rx->display_phone): ?>
                                    • <span class="tabular-nums"><?php echo e($rx->display_phone); ?></span>
                                <?php endif; ?>
                            </p>

                        </div>


                        <div class="bq-no-print flex flex-wrap items-center gap-2">

                            <button type="button" class="btn btn-default btn-sm"
                                @click="$dispatch('bq-rx-edit', <?php echo \Illuminate\Support\Js::from($rx->editPayload())->toHtml() ?>)">
                                <i data-lucide="pencil" class="size-4"></i>
                                تعديل الروشتة
                            </button>

                            <button type="button" class="btn btn-outline btn-sm"
                                data-print-trigger="rx-<?php echo e($rx->id); ?>" data-print-mode="rx">
                                <i data-lucide="printer" class="size-4"></i>
                                طباعة الروشتة
                            </button>

                            <form method="POST" action="<?php echo e(route('clinic.prescriptions.destroy', $rx)); ?>"
                                onsubmit="return confirm('حذف هذه الروشتة نهائيًا؟')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-outline btn-sm">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                    حذف
                                </button>
                            </form>

                        </div>

                    </div>


                    <?php if($meds->isNotEmpty()): ?>
                        <div class="mt-4 overflow-hidden rounded-xl border border-border/60">

                            <div
                                class="hidden grid-cols-[1.5fr_1fr_1fr_1fr_1fr] gap-3 bg-muted/40 px-4 py-3 text-xs font-semibold text-muted-foreground sm:grid">
                                <div>الدواء</div>
                                <div>الجرعة</div>
                                <div>التكرار</div>
                                <div>المدة</div>
                                <div>التوقيت</div>
                            </div>

                            <?php $__currentLoopData = $meds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div
                                    class="grid gap-2 border-b border-border/60 p-4 last:border-b-0 sm:grid-cols-[1.5fr_1fr_1fr_1fr_1fr] sm:items-center sm:gap-3 sm:px-4">

                                    <div>
                                        <p class="text-xs text-muted-foreground sm:hidden">الدواء</p>
                                        <p class="font-semibold"><?php echo e($med['name'] ?? ''); ?></p>
                                        <?php if(!empty($med['notes'])): ?>
                                            <p class="mt-0.5 text-xs text-muted-foreground"><?php echo e($med['notes']); ?></p>
                                        <?php endif; ?>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted-foreground sm:hidden">الجرعة</p>
                                        <p class="text-sm"><?php echo e($med['dose'] ?? '—'); ?></p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted-foreground sm:hidden">التكرار</p>
                                        <p class="text-sm"><?php echo e($med['frequency'] ?? '—'); ?></p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted-foreground sm:hidden">المدة</p>
                                        <p class="text-sm"><?php echo e($med['duration'] ?? '—'); ?></p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted-foreground sm:hidden">التوقيت</p>
                                        <p class="text-sm text-muted-foreground"><?php echo e($med['timing'] ?? '—'); ?></p>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    <?php endif; ?>


                    <?php if($rx->notes || $rx->next_visit_date): ?>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">

                            <?php if($rx->notes): ?>
                                <div
                                    class="rounded-xl bg-muted/40 p-3 <?php echo e($rx->next_visit_date ? '' : 'sm:col-span-2'); ?>">
                                    <p class="text-xs font-semibold text-muted-foreground">ملاحظات الطبيب</p>
                                    <p class="mt-1 text-sm" style="white-space:pre-line"><?php echo e($rx->notes); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if($rx->next_visit_date): ?>
                                <div class="rounded-xl bg-muted/40 p-3">
                                    <p class="text-xs font-semibold text-muted-foreground">موعد المتابعة</p>
                                    <p class="mt-1 text-sm"><?php echo e($rx->next_visit_date_label); ?></p>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                </div>

                
                <?php if (isset($component)) { $__componentOriginal4d9f717e1cf54ba851e5a1b9e51b5183 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4d9f717e1cf54ba851e5a1b9e51b5183 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.prescription-print','data' => ['rx' => $rx,'name' => $rx->display_name,'phone' => $rx->display_phone,'age' => $rx->patient?->birth_date?->age]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.prescription-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rx' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rx),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rx->display_name),'phone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rx->display_phone),'age' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rx->patient?->birth_date?->age)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4d9f717e1cf54ba851e5a1b9e51b5183)): ?>
<?php $attributes = $__attributesOriginal4d9f717e1cf54ba851e5a1b9e51b5183; ?>
<?php unset($__attributesOriginal4d9f717e1cf54ba851e5a1b9e51b5183); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4d9f717e1cf54ba851e5a1b9e51b5183)): ?>
<?php $component = $__componentOriginal4d9f717e1cf54ba851e5a1b9e51b5183; ?>
<?php unset($__componentOriginal4d9f717e1cf54ba851e5a1b9e51b5183); ?>
<?php endif; ?>

            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
<?php else: ?>
    <div class="clinic-surface-card p-6">
        <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-solid fa-file-medical','title' => request('search') ? 'لا توجد نتائج مطابقة للبحث' : 'لا توجد روشتات بعد','content' => request('search') ? 'جرّب اسمًا أو رقم هاتف مختلف.' : 'لم يتم تسجيل أي روشتات حتى الآن.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-solid fa-file-medical','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('search') ? 'لا توجد نتائج مطابقة للبحث' : 'لا توجد روشتات بعد'),'content' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('search') ? 'جرّب اسمًا أو رقم هاتف مختلف.' : 'لم يتم تسجيل أي روشتات حتى الآن.')]); ?>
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
    </div>

<?php endif; ?>
<?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/prescriptions/_list.blade.php ENDPATH**/ ?>