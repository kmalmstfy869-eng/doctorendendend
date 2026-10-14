<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/pagination.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/doctor/clinic/print.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/doctor/clinic/visits.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('title', 'الزيارات والكشوفات | دليل الأطباء'); ?>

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

    
    <?php if (isset($component)) { $__componentOriginal88c553753d1dacfad57e787957b8e054 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal88c553753d1dacfad57e787957b8e054 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.visit-form','data' => ['showTrigger' => false,'action' => route('clinic.visits.store'),'method' => 'POST']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.visit-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-trigger' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('clinic.visits.store')),'method' => 'POST']); ?>

        <main id="visits-print-area" class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

            
            <div class="clinic-surface-card mb-4 p-4 sm:p-6">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary">
                            <i data-lucide="stethoscope" class="size-6"></i>
                        </div>

                        <div>
                            <h1 class="text-xl font-bold text-foreground sm:text-2xl">الزيارات والكشوفات</h1>
                            <p class="mt-1 text-sm text-muted-foreground" id="visits-count">
                                <?php echo e($visits->total()); ?> زيارة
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
                                data-live-search-url="<?php echo e(route('clinic.visits.index')); ?>"
                                data-live-search-target="#visits-list"
                                data-live-search-pagination="#visits-pagination"
                                data-live-search-count="#visits-count"
                            >

                        </div>

                        <button type="button" class="btn btn-default" @click="openCreate()">
                            <i data-lucide="plus" class="size-4"></i>
                            زيارة جديدة
                        </button>

                    </div>

                </div>

            </div>

            
            <div id="visits-list">
                <?php echo $__env->make('doctor.clinic.visits._list', ['visits' => $visits], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div id="visits-pagination" class="bq-no-print">
                <?php echo e($visits->links('vendor.pagination.custom')); ?>

            </div>

        </main>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal88c553753d1dacfad57e787957b8e054)): ?>
<?php $attributes = $__attributesOriginal88c553753d1dacfad57e787957b8e054; ?>
<?php unset($__attributesOriginal88c553753d1dacfad57e787957b8e054); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal88c553753d1dacfad57e787957b8e054)): ?>
<?php $component = $__componentOriginal88c553753d1dacfad57e787957b8e054; ?>
<?php unset($__componentOriginal88c553753d1dacfad57e787957b8e054); ?>
<?php endif; ?>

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

<?php echo $__env->make('doctor.layouts.app_clinc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/visits/index.blade.php ENDPATH**/ ?>