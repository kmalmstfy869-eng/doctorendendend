<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/pagination.css')); ?>">
<?php $__env->stopPush(); ?>

<?php if (! $__env->hasRenderedOnce('modal-variants-css')): $__env->markAsRenderedOnce('modal-variants-css'); ?>
    <?php $__env->startPush('extra_style'); ?>
        <link rel="stylesheet" href="<?php echo e(asset('css/clinic/modal_variants.css')); ?>">
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php $__env->startSection('title', 'المواعيد المتاحة للحجز الإلكتروني | دليل الأطباء'); ?>

<?php $__env->startSection('content'); ?>
    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="truncate text-xl font-bold sm:text-2xl">المواعيد المتاحة للحجز الإلكتروني</h1>
                <p class="mt-1 text-sm text-muted-foreground">هذه المواعيد هي ما يراه المريض على الموقع. إغلاق موعد لا يؤثر
                    على جدول العيادة.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('clinic.schedules.index')); ?>">
                    <button class="btn btn-outline btn-sm">جدول العيادة</button>
                </a>
            </div>
        </div>

        <div class="clinic-surface-card mb-4 flex flex-col gap-3 p-3 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('clinic.slots.index', ['date' => $prevDate])); ?>" class="btn btn-outline btn-icon"
                    aria-label="اليوم السابق">
                    <i data-lucide="chevron-right" class="size-4"></i>
                </a>

                <a href="<?php echo e(route('clinic.slots.index', ['date' => $nextDate])); ?>" class="btn btn-outline btn-icon"
                    aria-label="اليوم التالي">
                    <i data-lucide="chevron-left" class="size-4"></i>
                </a>

                <?php if (! ($isToday)): ?>
                    <a href="<?php echo e(route('clinic.slots.index', ['date' => $todayDate])); ?>"
                        class="btn btn-secondary btn-sm">اليوم</a>
                <?php else: ?>
                    <span class="btn btn-secondary btn-sm pointer-events-none">اليوم</span>
                <?php endif; ?>
            </div>

            <p class="text-sm font-semibold"><?php echo e($date->translatedFormat('l، d F Y')); ?></p>

            <select class="field-select sm:w-40" data-filter-target="#slots-grid">
                <option value="all">كل الحالات</option>
                <option value="available">متاح</option>
                <option value="booked">محجوز</option>
                <option value="blocked">مغلق</option>
                <option value="expired">انتهى وقته</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-5">

            <div class="stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">إجمالي المواعيد</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums"><?php echo e($stats['total']); ?></p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-primary">
                        <i data-lucide="calendar-clock" class="size-5"></i>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">متاح</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums"><?php echo e($stats['available']); ?></p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-success">
                        <i data-lucide="lock-open" class="size-5"></i>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">محجوز</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums"><?php echo e($stats['booked']); ?></p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-info">
                        <i data-lucide="calendar-clock" class="size-5"></i>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">مغلق</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums"><?php echo e($stats['blocked']); ?></p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-danger">
                        <i data-lucide="lock" class="size-5"></i>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">انتهى وقته</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums"><?php echo e($stats['expired']); ?></p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-warning">
                        <i data-lucide="clock-alert" class="size-5"></i>
                    </span>
                </div>
            </div>

        </div>

        <form id="closeSlotsForm" action="<?php echo e(route('clinic.slots.close')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="date" value="<?php echo e($date->format('Y-m-d')); ?>">
            <input type="hidden" name="reason" id="closeReasonInput" value="">
        </form>

        <?php if(!$isPastDate && $stats['available'] > 0): ?>
            <div class="clinic-surface-card mt-4 flex flex-col gap-2 p-3">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-muted-foreground">حدد المواعيد المطلوب إغلاقها ثم اضغط الزر.</p>

                    <button type="button" id="bulkCloseBtn" class="btn btn-default btn-sm">
                        <i data-lucide="lock" class="size-3.5"></i> إغلاق المواعيد المحددة
                    </button>
                </div>

                <p id="bulkCloseMsg" class="hidden text-xs font-medium text-red-600"></p>
            </div>
        <?php endif; ?>

        <div class="mt-4">

            <div id="slots-grid" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">

                <?php $__empty_1 = true; $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="clinic-surface-card p-3.5" data-filter-value="<?php echo e($slot['status']); ?>"
                        data-search-text="<?php echo e($slot['start_time']); ?> <?php echo e($slot['label']); ?>">

                        <div class="flex items-start gap-3">

                            <?php if($slot['status'] === 'available'): ?>
                                <input type="checkbox" value="<?php echo e($slot['start_time']); ?>"
                                    class="checkbox mt-1 slot-checkbox" aria-label="تحديد">
                            <?php else: ?>
                                <span class="mt-1 size-4 inline-block"></span>
                            <?php endif; ?>

                            <div class="min-w-0 flex-1">

                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-bold tabular-nums">
                                        <?php echo e($slot['start_label']); ?> <?php echo e($slot['start_period']); ?> -
                                        <?php echo e($slot['end_label']); ?> <?php echo e($slot['end_period']); ?>

                                    </p>

                                    <?php if($slot['status'] === 'available'): ?>
                                        <span class="badge badge-success">متاح</span>
                                    <?php elseif($slot['status'] === 'booked'): ?>
                                        <span class="badge badge-info">محجوز</span>
                                    <?php elseif($slot['status'] === 'blocked'): ?>
                                        <span class="badge badge-danger">مغلق</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">انتهى وقته</span>
                                    <?php endif; ?>
                                </div>

                                <p class="mt-1.5 truncate text-xs text-muted-foreground">
                                    <?php echo e($slot['label']); ?>

                                </p>

                                <div class="mt-3 flex flex-wrap gap-2">

                                    <?php if($slot['status'] === 'expired'): ?>
                                        <span class="btn btn-outline btn-sm pointer-events-none opacity-60">
                                            تم إغلاقه تلقائيًا لانتهاء وقته
                                        </span>
                                    <?php elseif($slot['status'] === 'booked'): ?>
                                        <a
                                            href="<?php echo e(route('clinic.bookings.index', ['date' => $date->format('Y-m-d')])); ?>">
                                            <button type="button" class="btn btn-outline btn-sm">عرض الحجز</button>
                                        </a>
                                    <?php elseif($slot['status'] === 'blocked'): ?>
                                        <?php if(!empty($slot['blocked_time_passed'])): ?>
                                            <span class="btn btn-outline btn-sm pointer-events-none opacity-60">
                                                <i data-lucide="lock" class="size-3.5"></i> مغلق - انتهى وقته ولا يمكن
                                                فتحه
                                            </span>
                                        <?php else: ?>
                                            <form action="<?php echo e(route('clinic.slots.open', $slot['blocked_id'])); ?>"
                                                method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-outline btn-sm">
                                                    <i data-lucide="lock-open" class="size-3.5"></i> فتح
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="col-span-full">
                        <?php if($isPastDate): ?>
                            <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-regular fa-calendar-xmark','title' => 'هذا اليوم قد مضى','content' => 'لا يمكن عرض أو التعديل على مواعيد يوم سابق.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-regular fa-calendar-xmark','title' => 'هذا اليوم قد مضى','content' => 'لا يمكن عرض أو التعديل على مواعيد يوم سابق.']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-regular fa-calendar-xmark','title' => 'لا توجد مواعيد لهذا اليوم','content' => 'لا يوجد جدول عمل مفعّل لهذا اليوم.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-regular fa-calendar-xmark','title' => 'لا توجد مواعيد لهذا اليوم','content' => 'لا يوجد جدول عمل مفعّل لهذا اليوم.']); ?>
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

            </div>
        </div>

    </main>

    
    <div id="closeReasonModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4"
        style="background: rgba(0,0,0,.5);">
        <div class="clinic-surface-card modal-panel--edit w-full max-w-md bg-white p-4 sm:p-5" style="background:#fff;">

            <div class="modal-head">

                <span class="modal-head__icon">
                    <i data-lucide="lock" class="size-5"></i>
                </span>

                <div class="min-w-0 flex-1">
                    <h3 class="modal-head__title">تأكيد إغلاق المواعيد</h3>
                    <p id="closeReasonCount" class="modal-head__sub"></p>
                </div>

            </div>

            <label for="closeReasonTextarea" class="field-label mt-3 block">سبب الإغلاق (اختياري)</label>
            <textarea id="closeReasonTextarea" rows="3" class="field-select mt-1 w-full resize-none"
                placeholder="اكتب السبب هنا..."></textarea>

            <div class="modal-foot">
                <button type="button" id="closeReasonCancel" class="btn btn-outline btn-sm">إلغاء</button>
                <button type="button" id="closeReasonConfirm" class="btn btn-default btn-sm btn-submit">
                    <i data-lucide="lock" class="size-3.5"></i> تأكيد الإغلاق
                </button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            var form = document.getElementById('closeSlotsForm');
            var bulkBtn = document.getElementById('bulkCloseBtn');
            var msg = document.getElementById('bulkCloseMsg');

            var modal = document.getElementById('closeReasonModal');
            var modalCount = document.getElementById('closeReasonCount');
            var modalTextarea = document.getElementById('closeReasonTextarea');
            var modalCancel = document.getElementById('closeReasonCancel');
            var modalConfirm = document.getElementById('closeReasonConfirm');

            if (!form || !bulkBtn) return;

            function showMsg(text) {
                if (!msg) return;
                msg.textContent = text;
                msg.classList.remove('hidden');
            }

            function hideMsg() {
                if (!msg) return;
                msg.classList.add('hidden');
                msg.textContent = '';
            }

            function openModal(count) {
                modalCount.textContent = 'سيتم إغلاق ' + count + ' موعد/مواعيد محددة.';
                modalTextarea.value = '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            bulkBtn.addEventListener('click', function() {
                var checked = document.querySelectorAll('#slots-grid input.slot-checkbox:checked');

                if (checked.length === 0) {
                    showMsg('من فضلك حدد موعدًا واحدًا على الأقل لإغلاقه.');
                    return;
                }

                hideMsg();
                openModal(checked.length);
            });

            modalCancel.addEventListener('click', closeModal);

            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });

            modalConfirm.addEventListener('click', function() {
                var checked = document.querySelectorAll('#slots-grid input.slot-checkbox:checked');

                if (checked.length === 0) {
                    closeModal();
                    showMsg('من فضلك حدد موعدًا واحدًا على الأقل لإغلاقه.');
                    return;
                }

                form.querySelectorAll('input[name="times[]"]').forEach(function(el) {
                    el.remove();
                });

                checked.forEach(function(cb) {
                    var hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'times[]';
                    hidden.value = cb.value;
                    form.appendChild(hidden);
                });

                var reasonInput = document.getElementById('closeReasonInput');
                if (reasonInput) reasonInput.value = modalTextarea.value || '';

                form.submit();
            });
        })();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('doctor.layouts.app_clinc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/slots/index.blade.php ENDPATH**/ ?>