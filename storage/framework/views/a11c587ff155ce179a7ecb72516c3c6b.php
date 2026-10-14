<?php $__env->startSection('title', 'سجل الحجوزات | دليل الأطباء'); ?>

<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/pagination.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        /*
         * وقت الحجز:
         * - الحجز الأونلاين: start_time (الموعد المحجوز)
         * - حجز العيادة (start_time = NULL): وقت الوصول arrived_at
         * - لو الاتنين فاضيين: display_time القديم أو "—"
         */
        $formatBookingTime = function ($booking) {
            $raw = data_get($booking, 'start_time') ?: data_get($booking, 'arrived_at');

            if (!$raw) {
                return data_get($booking, 'display_time') ?: '—';
            }

            try {
                $time = \Carbon\Carbon::parse($raw);

                return $time->format('h:i') . ' ' . ($time->hour < 12 ? 'ص' : 'م');
            } catch (\Throwable $e) {
                return data_get($booking, 'display_time') ?: '—';
            }
        };
    ?>

    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <h1 class="truncate text-xl font-bold sm:text-2xl">
                    سجل الحجوزات
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    جميع الحجوزات المكتملة والملغاة والتي لم يحضر أصحابها.
                </p>

            </div>

        </div>

        <div data-tabs="bookings">

            
            <div class="tabs-list tabs-list-full">

                <a href="<?php echo e(request()->fullUrlWithQuery(['booking_filter' => 'today', 'page' => 1])); ?>"
                    class="tab-trigger <?php echo e($filter === 'today' ? 'active' : ''); ?>">
                    اليوم
                </a>

                <a href="<?php echo e(request()->fullUrlWithQuery(['booking_filter' => 'upcoming', 'page' => 1])); ?>"
                    class="tab-trigger <?php echo e($filter === 'upcoming' ? 'active' : ''); ?>">
                    القادمة
                </a>

                <a href="<?php echo e(request()->fullUrlWithQuery(['booking_filter' => 'past', 'page' => 1])); ?>"
                    class="tab-trigger <?php echo e($filter === 'past' ? 'active' : ''); ?>">
                    السابقة
                </a>

                <a href="<?php echo e(request()->fullUrlWithQuery(['booking_filter' => 'cancelled', 'page' => 1])); ?>"
                    class="tab-trigger <?php echo e($filter === 'cancelled' ? 'active' : ''); ?>">
                    الملغاة
                </a>

                <a href="<?php echo e(request()->fullUrlWithQuery(['booking_filter' => 'all', 'page' => 1])); ?>"
                    class="tab-trigger <?php echo e($filter === 'all' ? 'active' : ''); ?>">
                    الكل
                </a>

            </div>

            
            <form method="GET" action="<?php echo e(url()->current()); ?>"
                class="clinic-surface-card my-4 flex flex-col gap-3 p-3 sm:flex-row">

                <input type="hidden" name="booking_filter" value="<?php echo e($filter); ?>" id="history-booking-filter">

                <div class="relative flex-1">

                    <input type="text" name="search" value="<?php echo e($search); ?>"
                        placeholder="ابحث باسم المريض أو الهاتف" autocomplete="off" data-live-search
                        data-live-search-url="<?php echo e(route('clinic.history')); ?>" data-live-search-target="#history-results"
                        data-live-search-pagination="#history-pagination"
                        data-live-search-preserve="#history-booking-filter,#history-source" class="field-input">

                </div>

                <select name="source" id="history-source" class="field-select sm:w-44">

                    <option value="all" <?php echo e($source === 'all' ? 'selected' : ''); ?>>
                        كل المصادر
                    </option>

                    <option value="online" <?php echo e($source === 'online' ? 'selected' : ''); ?>>
                        أونلاين
                    </option>

                    <option value="clinic" <?php echo e($source === 'clinic' ? 'selected' : ''); ?>>
                        من العيادة
                    </option>

                </select>

            </form>

            
            <div id="history-results">

                <?php if($bookings->count()): ?>

                    
                    <div class="clinic-surface-card hidden overflow-hidden md:block">

                        <div class="w-full overflow-x-auto">

                            <table class="clinic-table w-full min-w-[1000px]">

                                <thead>

                                    <tr>

                                        <th>🧡</th>

                                        <th>
                                            المريض
                                        </th>

                                        <th>
                                            التاريخ والوقت
                                        </th>

                                        <th>
                                            المصدر
                                        </th>

                                        <th>
                                            الخدمة
                                        </th>

                                        <th>
                                            الحالة
                                        </th>

                                        <th>
                                            الدفع
                                        </th>
                                        <?php if (! ($isAssistant)): ?>
                                            <th class="text-center">
                                                إجراءات
                                            </th>
                                        <?php endif; ?>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="border-t border-border hover:bg-muted/40">

                                            
                                            <td class="px-4 py-3 font-semibold tabular-nums">

                                                🧡 <?php echo e($booking->display_number); ?>


                                            </td>

                                            
                                            <td class="px-4 py-3">

                                                <?php if($isClinicSystem && $booking->patient_id): ?>
                                                    <a href="<?php echo e(route('clinic.patients.show', $booking->patient_id)); ?>"
                                                        class="font-medium text-primary hover:underline">

                                                        <?php echo e($booking->patient_name); ?>


                                                    </a>
                                                <?php else: ?>
                                                    <p class="font-medium">
                                                        <?php echo e($booking->patient_name); ?>

                                                    </p>
                                                <?php endif; ?>

                                                <p class="text-xs text-muted-foreground tabular-nums">

                                                    <?php echo e($booking->patient_phone); ?>


                                                </p>

                                            </td>

                                            
                                            <td class="px-4 py-3 tabular-nums">

                                                <p>
                                                    <?php echo e($booking->display_date); ?>

                                                </p>

                                                <p class="text-xs text-muted-foreground">
                                                    <?php echo e($formatBookingTime($booking)); ?>

                                                </p>

                                            </td>

                                            
                                            <td class="px-4 py-3">

                                                <span class="badge <?php echo e($booking->source_class); ?>">
                                                    <?php echo e($booking->source_label); ?>

                                                </span>

                                            </td>

                                            
                                            <td class="px-4 py-3">

                                                <?php echo e($booking->service_label); ?>


                                            </td>

                                            
                                            <td class="px-4 py-3">

                                                <span class="badge <?php echo e($booking->status_class); ?>">
                                                    <?php echo e($booking->status_label); ?>

                                                </span>

                                            </td>

                                            
                                            <td class="px-4 py-3 tabular-nums">

                                                <p class="text-sm font-semibold <?php echo e($booking->payment_class); ?>">

                                                    <?php echo e($booking->payment_label); ?>


                                                </p>

                                                <?php if((float) $booking->paid > 0): ?>
                                                    <p class="mt-1 text-xs text-muted-foreground">

                                                        المدفوع:
                                                        <?php echo e(number_format((float) $booking->paid, 2)); ?>

                                                        ج.م

                                                    </p>
                                                <?php endif; ?>

                                                <?php if((float) $booking->price > 0): ?>
                                                    <p class="text-xs text-muted-foreground">

                                                        الإجمالي:
                                                        <?php echo e(number_format((float) $booking->price, 2)); ?>

                                                        ج.م

                                                    </p>
                                                <?php endif; ?>

                                            </td>

                                            <?php if (! ($isAssistant)): ?>
                                                <td class="px-4 py-3">

                                                    <div class="dropdown relative">

                                                        <button type="button" class="btn btn-icon-sm" data-dropdown-trigger
                                                            aria-label="إجراءات الحجز">

                                                            <i data-lucide="more-horizontal"></i>

                                                        </button>

                                                        <div class="dropdown-menu min-w-[200px]">

                                                            <button type="button" class="dropdown-item" data-edit-payment
                                                                data-id="<?php echo e($booking->id); ?>"
                                                                data-name="<?php echo e($booking->patient_name); ?>"
                                                                data-price="<?php echo e((float) $booking->price); ?>"
                                                                data-paid="<?php echo e((float) $booking->paid); ?>">

                                                                <i data-lucide="wallet"></i>

                                                                تعديل الدفع

                                                            </button>
                                                            <form method="POST"
                                                                action="<?php echo e(route('clinic.bookings.destroy', $booking)); ?>"
                                                                onsubmit="return confirm('حذف هذا الحجز نهائيًا؟')">

                                                                <?php echo csrf_field(); ?>
                                                                <?php echo method_field('DELETE'); ?>

                                                                <button type="submit" class="dropdown-item danger">

                                                                    <i data-lucide="trash-2"></i>

                                                                    حذف الحجز

                                                                </button>

                                                            </form>
                                                        </div>

                                                    </div>

                                                </td>
                                            <?php endif; ?>

                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    
                    <div class="space-y-3 md:hidden">

                        <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="clinic-surface-card p-4">

                                
                                <div class="mb-3 flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <?php if($isClinicSystem && $booking->patient_id): ?>
                                            <a href="<?php echo e(route('clinic.patients.show', $booking->patient_id)); ?>"
                                                class="font-medium text-primary hover:underline">

                                                <?php echo e($booking->patient_name); ?>


                                            </a>
                                        <?php else: ?>
                                            <p class="font-medium">
                                                <?php echo e($booking->patient_name); ?>

                                            </p>
                                        <?php endif; ?>

                                        <p class="mt-1 text-xs text-muted-foreground tabular-nums">

                                            <?php echo e($booking->patient_phone); ?>


                                        </p>

                                    </div>

                                    <span class="badge <?php echo e($booking->status_class); ?> shrink-0">

                                        <?php echo e($booking->status_label); ?>


                                    </span>

                                </div>

                                
                                <div class="grid grid-cols-2 gap-3 border-y border-border py-3">

                                    <div>

                                        <p class="text-xs text-muted-foreground">
                                            التاريخ
                                        </p>

                                        <p class="mt-1 text-sm font-medium tabular-nums">
                                            <?php echo e($booking->display_date); ?>

                                        </p>

                                    </div>

                                    <div>

                                        <p class="text-xs text-muted-foreground">
                                            الوقت
                                        </p>

                                        <p class="mt-1 text-sm font-medium tabular-nums">
                                            <?php echo e($formatBookingTime($booking)); ?>

                                        </p>

                                    </div>

                                </div>

                                
                                <div class="mt-3 space-y-2">

                                    
                                    <div class="flex items-center justify-between gap-3 text-sm">

                                        <span class="text-muted-foreground">
                                            المصدر
                                        </span>

                                        <span class="badge <?php echo e($booking->source_class); ?>">
                                            <?php echo e($booking->source_label); ?>

                                        </span>

                                    </div>

                                    
                                    <div class="flex items-center justify-between gap-3 text-sm">

                                        <span class="text-muted-foreground">
                                            الخدمة
                                        </span>

                                        <span class="text-end">
                                            <?php echo e($booking->service_label); ?>

                                        </span>

                                    </div>

                                    
                                    <div class="flex items-center justify-between gap-3 text-sm">

                                        <span class="text-muted-foreground">
                                            الدفع
                                        </span>

                                        <div class="text-end">

                                            <p class="font-semibold <?php echo e($booking->payment_class); ?>">

                                                <?php echo e($booking->payment_label); ?>


                                            </p>

                                            <?php if((float) $booking->paid > 0): ?>
                                                <p class="mt-1 text-xs text-muted-foreground tabular-nums">

                                                    المدفوع:
                                                    <?php echo e(number_format((float) $booking->paid, 2)); ?>

                                                    ج.م

                                                </p>
                                            <?php endif; ?>

                                            <?php if((float) $booking->price > 0): ?>
                                                <p class="text-xs text-muted-foreground tabular-nums">

                                                    الإجمالي:
                                                    <?php echo e(number_format((float) $booking->price, 2)); ?>

                                                    ج.م

                                                </p>
                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </div>

                                <?php if (! ($isAssistant)): ?>
                                    <div class="mt-4 flex gap-2 border-t border-border pt-3">

                                        <button type="button" class="btn btn-default flex-1" data-edit-payment
                                            data-id="<?php echo e($booking->id); ?>" data-name="<?php echo e($booking->patient_name); ?>"
                                            data-price="<?php echo e((float) $booking->price); ?>"
                                            data-paid="<?php echo e((float) $booking->paid); ?>">

                                            <i data-lucide="wallet" class="size-4">
                                            </i>

                                            تعديل الدفع

                                        </button>
                                        <form method="POST" action="<?php echo e(route('clinic.bookings.destroy', $booking)); ?>"
                                            onsubmit="return confirm('حذف هذا الحجز نهائيًا؟')">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit" class="btn btn-destructive" aria-label="حذف الحجز">

                                                <i data-lucide="trash-2" class="size-4">
                                                </i>

                                            </button>

                                        </form>
                                    </div>
                                <?php endif; ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-solid fa-magnifying-glass','title' => 'لا توجد حجوزات','content' => 'لم يتم العثور على حجوزات مطابقة للبحث أو الفلاتر المحددة.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-solid fa-magnifying-glass','title' => 'لا توجد حجوزات','content' => 'لم يتم العثور على حجوزات مطابقة للبحث أو الفلاتر المحددة.']); ?>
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

            
            <div id="history-pagination" class="mt-4">

                <?php echo e($bookings->links('vendor.pagination.custom')); ?>


            </div>

        </div>

    </main>

    <?php if (isset($component)) { $__componentOriginalfa971874f0cc23530af77fd742593001 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa971874f0cc23530af77fd742593001 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.edit-payment-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.edit-payment-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa971874f0cc23530af77fd742593001)): ?>
<?php $attributes = $__attributesOriginalfa971874f0cc23530af77fd742593001; ?>
<?php unset($__attributesOriginalfa971874f0cc23530af77fd742593001); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa971874f0cc23530af77fd742593001)): ?>
<?php $component = $__componentOriginalfa971874f0cc23530af77fd742593001; ?>
<?php unset($__componentOriginalfa971874f0cc23530af77fd742593001); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('extra_java'); ?>
    
    <script src="<?php echo e(asset('js/clinic/live_search.js')); ?>"></script>

    
    <script>
        document.getElementById('history-source')?.addEventListener('change', function() {
            const input = document.querySelector('[data-live-search]');

            if (input) {
                input.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });
    </script>

    
    <script>
        window.BookingPageConfig = {

            csrfToken: <?php echo json_encode(csrf_token(), 15, 512) ?>,

            isClinicSystem: <?php echo json_encode((bool) $isClinicSystem, 15, 512) ?>,

            queueDataUrl: <?php echo json_encode(route('clinic.queue.data'), 15, 512) ?>,

            patientSearchUrl: <?php echo json_encode(route('clinic.bookings.patients.search'), 15, 512) ?>,

            callUrlTemplate: <?php echo json_encode(route('clinic.bookings.call', ['booking' => '__BOOKING_ID__']), 512) ?>,

            startUrlTemplate: <?php echo json_encode(route('clinic.bookings.start', ['booking' => '__BOOKING_ID__']), 512) ?>,

            finishUrlTemplate: <?php echo json_encode(route('clinic.bookings.finish', ['booking' => '__BOOKING_ID__']), 512) ?>,

            serviceUrlTemplate: <?php echo json_encode(route('clinic.bookings.update-service', ['booking' => '__BOOKING_ID__']), 512) ?>,

            bookingsBaseUrl: <?php echo json_encode(url('/clinic/bookings'), 15, 512) ?>,

            patientMode: <?php echo json_encode(old('new_patient_name') || old('patient_phone') ? 'new' : 'existing', 15, 512) ?>,

            hasNewBookingErrors: <?php echo json_encode($errors->any() && !$errors->payment->any() && !$errors->service->any(), 15, 512) ?>,

            hasPaymentErrors: <?php echo json_encode($errors->payment->any(), 15, 512) ?>,

            hasServiceErrors: <?php echo json_encode($errors->service->any(), 15, 512) ?>,

        };
    </script>

    
    <script src="<?php echo e(asset('js/clinic/booking-index.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('doctor.layouts.app_clinc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/clinic/booking/history.blade.php ENDPATH**/ ?>