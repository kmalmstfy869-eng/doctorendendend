<?php
    $name = $specialty->name;
    $desc = 'تعرف على أطباء ' . $name . ' المعتمدين في ' . config('app.name') . ' وقارن بينهم حسب المنطقة والسعر.';
    $canonical = route('specialties.show', $specialty->slug);
    $noindex = $doctors->total() === 0 || $isFiltered;
    $pageCanonical = (! $isFiltered && $doctors->currentPage() > 1)
        ? $canonical . '?page=' . $doctors->currentPage()
        : $canonical;
?>

<?php $__env->startSection('title', config('app.name') . ' | ' . $name); ?>
<?php $__env->startSection('meta_description', $desc); ?>
<?php $__env->startPush('jsonld'); ?>
<?php echo $__env->make('home.layout._jsonld', ['data' => \App\Support\JsonLd::page('specialties', [$name, route('specialties.show', $specialty->slug, false)])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('canonical', $pageCanonical); ?>
<?php $__env->startSection('robots', $noindex ? 'noindex,follow' : 'index,follow'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/public/specialty-page.css')); ?>?v=<?php echo e(@filemtime(public_path('css/public/specialty-page.css')) ?: time()); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginal4638470e2252daaacf3a7056bec03606 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4638470e2252daaacf3a7056bec03606 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.hero.secondhero','data' => ['title' => 'التخصصات الطبية','address' => 'ابحث حسب المنطقه والسعر','contet1' => 'أطباء','contentContinuation' => $name,'note' => $desc]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.hero.secondhero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'التخصصات الطبية','address' => 'ابحث حسب المنطقه والسعر','contet1' => 'أطباء','content_continuation' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'note' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($desc)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4638470e2252daaacf3a7056bec03606)): ?>
<?php $attributes = $__attributesOriginal4638470e2252daaacf3a7056bec03606; ?>
<?php unset($__attributesOriginal4638470e2252daaacf3a7056bec03606); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4638470e2252daaacf3a7056bec03606)): ?>
<?php $component = $__componentOriginal4638470e2252daaacf3a7056bec03606; ?>
<?php unset($__componentOriginal4638470e2252daaacf3a7056bec03606); ?>
<?php endif; ?>

    <section class="spx-filter-wrap">
        <div class="container">
            <form class="spx-filter-bar" id="specialtyFilterForm" action="<?php echo e($canonical); ?>" method="GET" role="search">

                <label class="spx-field spx-field--search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" name="q" id="doctorSearch" maxlength="60" autocomplete="off"
                        value="<?php echo e($q); ?>" placeholder="ابحث باسم الطبيب..." aria-label="بحث باسم الطبيب">
                </label>

                <label class="spx-field">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <select name="area" id="cityFilter" aria-label="المنطقة">
                        <option value="">كل المناطق</option>
                        <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($area->id); ?>" <?php if($areaId === $area->id): echo 'selected'; endif; ?>><?php echo e($area->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <label class="spx-field">
                    <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
                    <select name="sort" id="sortDoctors" aria-label="الترتيب">
                        <option value="default">الترتيب الافتراضي</option>
                        <option value="price" <?php if($sort === 'price'): echo 'selected'; endif; ?>>الأقل سعرًا</option>
                    </select>
                </label>

                <button type="button" class="spx-clear" id="clearFilters">
                    <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                    مسح
                </button>

                <noscript><button type="submit" class="spx-clear">بحث</button></noscript>
            </form>

            <p class="spx-count" aria-live="polite">
                تم العثور على <strong id="resultCount"><?php echo e($doctors->total()); ?></strong> طبيب
            </p>
        </div>
    </section>

    <section class="doctors-section">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">
                        <i class="fa-solid fa-users"></i>
                        قائمة الأطباء
                    </span>
                    <h2>جميع الأطباء لتخصص <?php echo e($name); ?></h2>
                    <p>اختر الطبيب واطلع على ملفه والبيانات المتاحة.</p>
                </div>
            </div>

            <div id="doctorsResults" data-url="<?php echo e($canonical); ?>">
                <?php echo $__env->make('home.doctors._grid', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

        </div>
    </section>

    <?php $__env->startPush('scripts'); ?>
        <script src="<?php echo e(asset('js/specialty_filter.js')); ?>?v=<?php echo e(@filemtime(public_path('js/specialty_filter.js')) ?: time()); ?>"></script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('home.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\end\resources\views/home/specialty/show.blade.php ENDPATH**/ ?>