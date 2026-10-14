<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/pagination.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/doctor/clinic/print.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('title', 'الروشتات | دليل الأطباء'); ?>

<?php $__env->startSection('content'); ?>

    
    <?php if (isset($component)) { $__componentOriginal74b46d77aa27a401d95abc07d00c1ff9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal74b46d77aa27a401d95abc07d00c1ff9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.print-letterhead','data' => ['doctor' => $doctor]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.print-letterhead'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['doctor' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($doctor)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal74b46d77aa27a401d95abc07d00c1ff9)): ?>
<?php $attributes = $__attributesOriginal74b46d77aa27a401d95abc07d00c1ff9; ?>
<?php unset($__attributesOriginal74b46d77aa27a401d95abc07d00c1ff9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal74b46d77aa27a401d95abc07d00c1ff9)): ?>
<?php $component = $__componentOriginal74b46d77aa27a401d95abc07d00c1ff9; ?>
<?php unset($__componentOriginal74b46d77aa27a401d95abc07d00c1ff9); ?>
<?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginalc582acabef3e87c0211345f29753d199 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc582acabef3e87c0211345f29753d199 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.prescription-form','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.prescription-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc582acabef3e87c0211345f29753d199)): ?>
<?php $attributes = $__attributesOriginalc582acabef3e87c0211345f29753d199; ?>
<?php unset($__attributesOriginalc582acabef3e87c0211345f29753d199); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc582acabef3e87c0211345f29753d199)): ?>
<?php $component = $__componentOriginalc582acabef3e87c0211345f29753d199; ?>
<?php unset($__componentOriginalc582acabef3e87c0211345f29753d199); ?>
<?php endif; ?>

    
    <main id="prescriptions-print-area" x-data class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        
        <div class="clinic-surface-card mb-4 p-4 sm:p-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex items-center gap-3">

                    <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary">
                        <i data-lucide="file-text" class="size-6"></i>
                    </div>

                    <div>
                        <h1 class="text-xl font-bold text-foreground sm:text-2xl">الروشتات</h1>
                        <p class="mt-1 text-sm text-muted-foreground" id="rx-count">
                            <?php echo e($prescriptions->total()); ?> روشتة
                        </p>
                    </div>

                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                    <div class="relative">

                        <i data-lucide="search"
                            class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground"></i>

                        <input
                            type="text"
                            name="search"
                            value="<?php echo e($search); ?>"
                            class="field-input ps-9"
                            placeholder="ابحث باسم المريض أو رقم الهاتف"
                            autocomplete="off"
                            data-live-search
                            data-live-search-url="<?php echo e(route('clinic.prescriptions.index')); ?>"
                            data-live-search-target="#rx-list"
                            data-live-search-pagination="#rx-pagination"
                            data-live-search-count="#rx-count"
                        >

                    </div>

                    <button type="button" class="btn btn-default" @click="$dispatch('bq-rx-create')">
                        <i data-lucide="file-plus" class="size-4"></i>
                        روشتة جديدة
                    </button>

                </div>

            </div>

        </div>

        
        <div id="rx-list">
            <?php echo $__env->make('doctor.clinic.prescriptions._list', ['prescriptions' => $prescriptions], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div id="rx-pagination" class="bq-no-print">
            <?php echo e($prescriptions->links('vendor.pagination.custom')); ?>

        </div>

    </main>

    <?php $__env->startPush('extra_java'); ?>
        <script src="<?php echo e(asset('js/clinic/live_search.js')); ?>"></script>
        <script src="<?php echo e(asset('js/clinic/print.js')); ?>"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('doctor.layouts.app_clinc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/prescriptions/index.blade.php ENDPATH**/ ?>