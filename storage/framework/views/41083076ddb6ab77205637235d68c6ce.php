<?php $__env->startSection('title', 'المدفوعات والإيرادات | ' . config('app.name')); ?>
<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/pagination.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/doctor/clinic/clinic-payments.css')); ?>">

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $fmt = fn ($n) => \App\Support\Money::fmt($n);
        $hasFilters = $q !== '' || $type;

        $todayNet = (float) $today['income'] - (float) $today['expense'];
        $periodNet = (float) $period['income'] - (float) $period['expense'];
    ?>

    <main class="mx-auto w-full max-w-[1400px] px-3 py-5 sm:px-5 sm:py-6">

        
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="truncate text-xl font-bold sm:text-2xl">المدفوعات والإيرادات</h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    إيرادات الحجوزات + الفواتير والمصروفات المسجلة يدويًا.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <?php if (isset($component)) { $__componentOriginaldcdbb4f6fad68979a3502fa04b546a9c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldcdbb4f6fad68979a3502fa04b546a9c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doctor.clinic.invoice-form','data' => ['serviceNames' => $serviceNames]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doctor.clinic.invoice-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service-names' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($serviceNames)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldcdbb4f6fad68979a3502fa04b546a9c)): ?>
<?php $attributes = $__attributesOriginaldcdbb4f6fad68979a3502fa04b546a9c; ?>
<?php unset($__attributesOriginaldcdbb4f6fad68979a3502fa04b546a9c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldcdbb4f6fad68979a3502fa04b546a9c)): ?>
<?php $component = $__componentOriginaldcdbb4f6fad68979a3502fa04b546a9c; ?>
<?php unset($__componentOriginaldcdbb4f6fad68979a3502fa04b546a9c); ?>
<?php endif; ?>
            </div>
        </div>


        
        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">

            
            <div class="stat-card">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">
                            إيراد اليوم
                        </p>

                        <p class="mt-2 text-2xl font-bold tabular-nums">
                            <?php echo e($fmt($today['income'])); ?> ج.م
                        </p>

                        <div class="mt-1 flex flex-wrap items-center gap-1 text-xs text-muted-foreground">

                            <span>
                                مصروفات اليوم:
                            </span>

                            <span class="font-semibold text-destructive">
                                <?php echo e($fmt($today['expense'])); ?> ج.م
                            </span>

                            <?php if((float) $today['expense'] > 0): ?>
                                <i data-lucide="arrow-down" class="size-3.5 text-destructive"></i>
                            <?php endif; ?>

                        </div>

                    </div>

                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-success">
                        <i data-lucide="wallet" class="size-5"></i>
                    </span>

                </div>

            </div>


            
            <div class="stat-card">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">
                            إيراد الفترة
                        </p>

                        <p class="mt-2 text-2xl font-bold tabular-nums">
                            <?php echo e($fmt($period['income'])); ?> ج.م
                        </p>

                        
                        <div class="mt-1 flex flex-wrap items-center gap-1 text-xs">

                            <span class="text-muted-foreground">
                                الصافي:
                            </span>

                            <?php if($periodNet > 0): ?>

                                <span class="font-semibold text-success">
                                    +<?php echo e($fmt($periodNet)); ?> ج.م
                                </span>

                                <i
                                    data-lucide="arrow-up"
                                    class="size-3.5 text-success"
                                ></i>

                            <?php elseif($periodNet < 0): ?>

                                <span class="font-semibold text-destructive">
                                    −<?php echo e($fmt(abs($periodNet))); ?> ج.م
                                </span>

                                <i
                                    data-lucide="arrow-down"
                                    class="size-3.5 text-destructive"
                                ></i>

                            <?php else: ?>

                                <span class="font-semibold text-muted-foreground">
                                    0 ج.م
                                </span>

                                <i
                                    data-lucide="minus"
                                    class="size-3.5 text-muted-foreground"
                                ></i>

                            <?php endif; ?>

                        </div>

                    </div>

                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-primary">
                        <i data-lucide="trending-up" class="size-5"></i>
                    </span>

                </div>

            </div>


            
            <div class="stat-card">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">
                            مصروفات الفترة
                        </p>

                        <p class="mt-2 text-2xl font-bold tabular-nums text-destructive">
                            <?php echo e($fmt($period['expense'])); ?> ج.م
                        </p>

                        <div class="mt-1 flex items-center gap-1 text-xs">

                            <span class="text-muted-foreground">
                                مسجلة يدويًا
                            </span>

                            <?php if((float) $period['expense'] > 0): ?>
                                <i
                                    data-lucide="arrow-down"
                                    class="size-3.5 text-destructive"
                                ></i>
                            <?php endif; ?>

                        </div>

                    </div>

                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-danger">
                        <i data-lucide="trending-down" class="size-5"></i>
                    </span>

                </div>

            </div>


            
            <div class="stat-card">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        <p class="truncate text-xs font-medium text-muted-foreground sm:text-sm">
                            مستحقات غير محصلة
                        </p>

                        <p class="mt-2 text-2xl font-bold tabular-nums">
                            <?php echo e($fmt($dues->total)); ?> ج.م
                        </p>

                        <p class="mt-1 text-xs text-muted-foreground">
                            <?php echo e($dues->c); ?> حجز
                        </p>

                    </div>

                    <span class="grid size-10 shrink-0 place-items-center rounded-xl badge-warning">
                        <i data-lucide="clock" class="size-5"></i>
                    </span>

                </div>

            </div>

        </div>


        
        <div class="section-card mb-4">

            <div class="section-card-header">
                <h2 class="text-sm font-bold sm:text-base">
                    إيرادات آخر 7 أيام
                </h2>
            </div>

            <div class="section-card-body">

                <div class="h-56 w-full">

                    <div class="mini-chart">

                        <?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div
                                class="bar-col"
                                title="<?php echo e($fmt($day['total'])); ?> ج.م"
                            >

                                <div
                                    class="bar"
                                    style="height:<?php echo e($day['height']); ?>%; background-color:var(--primary);"
                                ></div>

                                <span class="bar-label">
                                    <?php echo e($day['label']); ?>

                                </span>

                            </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                </div>

            </div>

        </div>


        
        <form
            method="GET"
            class="clinic-surface-card my-4 flex flex-col gap-3 p-3 sm:flex-row sm:flex-wrap sm:items-end"
        >

            <div class="relative flex-1">

                <?php if($hasFilters): ?>

                    <a
                        href="<?php echo e(route('clinic.payments.index')); ?>"
                        class="btn btn-destructive btn-sm absolute left-2 z-10 flex items-center justify-center gap-1"
                        title="إلغاء الفلاتر"
                    >
                        <span class="text-xs font-bold leading-none">
                            ✕
                        </span>
                    </a>

                <?php endif; ?>

                <input
                    type="text"
                    name="q"
                    value="<?php echo e($q); ?>"
                    class="field-input ps-9 pl-9"
                    placeholder="ابحث باسم المريض أو البيان..."
                >

                <i
                    data-lucide="search"
                    class="pointer-events-none absolute inset-y-0 start-3 my-auto size-4 text-muted-foreground"
                ></i>

            </div>


            <select
                name="type"
                class="field-select sm:w-40"
            >

                <option value="">
                    كل الأنواع
                </option>

                <option
                    value="income"
                    <?php if($type === 'income'): echo 'selected'; endif; ?>
                >
                    إيراد
                </option>

                <option
                    value="expense"
                    <?php if($type === 'expense'): echo 'selected'; endif; ?>
                >
                    مصروف
                </option>

                <option
                    value="due"
                    <?php if($type === 'due'): echo 'selected'; endif; ?>
                >
                    مستحق
                </option>

            </select>


            <input
                type="date"
                name="from"
                value="<?php echo e($from); ?>"
                dir="ltr"
                class="field-input sm:w-40"
            >

            <input
                type="date"
                name="to"
                value="<?php echo e($to); ?>"
                dir="ltr"
                class="field-input sm:w-40"
            >


            <button
                type="submit"
                class="btn btn-default"
            >

                <i
                    data-lucide="search"
                    class="size-4"
                ></i>

                تطبيق

            </button>

        </form>


        <p class="mb-3 text-xs text-muted-foreground">

            <?php echo e(\Carbon\Carbon::parse($from)->translatedFormat('j F Y')); ?>


            —

            <?php echo e(\Carbon\Carbon::parse($to)->translatedFormat('j F Y')); ?>


        </p>


        
        <div id="payments-results">

            <?php if($rows->count()): ?>


                
                <div class="clinic-surface-card hidden overflow-hidden md:block">

                    <div class="w-full overflow-x-auto">

                        <table class="clinic-table w-full min-w-[900px]">

                            <thead>

                                <tr>

                                    <th>
                                        التاريخ
                                    </th>

                                    <th>
                                        المريض / الجهة
                                    </th>

                                    <th>
                                        البيان
                                    </th>

                                    <th>
                                        النوع
                                    </th>

                                    <th>
                                        الدفع
                                    </th>

                                    <th class="text-center">
                                        إجراءات
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <?php
                                        $isBooking = $row->source === 'booking';

                                        $isExpense =
                                            $row->type === 'expense';

                                        $remaining =
                                            $isBooking
                                                ? max(
                                                    0,
                                                    (float) $row->expected -
                                                    (float) $row->amount
                                                )
                                                : 0;

                                        $hasNote =
                                            ! empty(
                                                trim(
                                                    (string) ($row->notes ?? '')
                                                )
                                            );
                                    ?>


                                    <tr class="border-t border-border hover:bg-muted/40">


                                        <td class="px-4 py-3 tabular-nums">

                                            <?php echo e(\Carbon\Carbon::parse($row->row_date)->translatedFormat('j F Y')); ?>


                                        </td>


                                        <td class="px-4 py-3">

                                            <?php if(! empty($row->patient_id)): ?>

                                                <a
                                                    href="<?php echo e(route('clinic.patients.show', $row->patient_id)); ?>"
                                                    class="font-medium text-primary hover:underline"
                                                >
                                                    <?php echo e($row->patient_name ?: '—'); ?>

                                                </a>

                                            <?php else: ?>

                                                <p class="font-medium">
                                                    <?php echo e($row->patient_name ?: 'العيادة'); ?>

                                                </p>

                                            <?php endif; ?>

                                        </td>


                                        <td class="px-4 py-3">

                                            <p>
                                                <?php echo e($row->title ?: '—'); ?>

                                            </p>

                                            <p class="text-xs text-muted-foreground">

                                                <?php echo e($isBooking ? 'من الحجز' : 'مسجل يدويًا'); ?>


                                            </p>

                                        </td>


                                        <td class="px-4 py-3">

                                            <?php if($isExpense): ?>

                                                <span class="badge badge-danger">
                                                    مصروف
                                                </span>

                                            <?php else: ?>

                                                <div class="flex flex-wrap items-center gap-1.5">

                                                    <span class="badge badge-success">
                                                        إيراد
                                                    </span>

                                                    <?php if($isBooking && $remaining > 0): ?>

                                                        <span class="badge badge-warning">
                                                            مستحق
                                                        </span>

                                                    <?php endif; ?>

                                                </div>

                                            <?php endif; ?>

                                        </td>


                                        <td class="px-4 py-3 tabular-nums">

                                            <p class="font-semibold <?php echo e($isExpense ? 'text-destructive' : ''); ?>">

                                                <?php echo e($isExpense ? 'المصروف: −' : 'المدفوع: '); ?>


                                                <?php echo e($fmt($row->amount)); ?> ج.م

                                            </p>


                                            <?php if($isBooking): ?>

                                                <p class="mt-1 text-xs text-muted-foreground">

                                                    الإجمالي:
                                                    <?php echo e($fmt($row->expected)); ?>

                                                    ج.م

                                                </p>


                                                <?php if($remaining > 0): ?>

                                                    <p class="text-xs text-warning">

                                                        المتبقي:
                                                        <?php echo e($fmt($remaining)); ?>

                                                        ج.م

                                                    </p>

                                                <?php endif; ?>

                                            <?php endif; ?>

                                        </td>


                                        <td class="px-4 py-3 text-center">

                                            <?php if($isBooking): ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-icon-sm"
                                                    data-edit-payment
                                                    data-id="<?php echo e($row->row_id); ?>"
                                                    data-name="<?php echo e($row->patient_name); ?>"
                                                    data-price="<?php echo e((float) $row->expected); ?>"
                                                    data-paid="<?php echo e((float) $row->amount); ?>"
                                                    title="تعديل الدفع"
                                                    aria-label="تعديل الدفع"
                                                >

                                                    <i
                                                        data-lucide="wallet"
                                                        class="size-4"
                                                    ></i>

                                                </button>

                                            <?php else: ?>

                                                <div class="dropdown relative inline-block">

                                                    <button
                                                        type="button"
                                                        class="btn btn-icon-sm"
                                                        data-dropdown-trigger
                                                        aria-label="إجراءات الحركة"
                                                    >

                                                        <i data-lucide="more-horizontal"></i>

                                                    </button>


                                                    <div class="dropdown-menu dropdown-menu-end min-w-[200px]">

                                                        <button
                                                            type="button"
                                                            class="dropdown-item"
                                                            data-pay-edit
                                                            data-url="<?php echo e(route('clinic.payments.update', $row->row_id)); ?>"
                                                            data-title="<?php echo e($row->title ?: 'الحركة'); ?>"
                                                            data-amount="<?php echo e((float) $row->amount); ?>"
                                                        >

                                                            <i data-lucide="wallet"></i>

                                                            تعديل المبلغ

                                                        </button>

                                                        <div class="my-1 h-px bg-border"></div>

                                                        <?php if($hasNote): ?>

                                                            <button
                                                                type="button"
                                                                class="dropdown-item"
                                                                data-payment-note
                                                                data-note="<?php echo e($row->notes); ?>"
                                                                data-title="<?php echo e($row->title ?: 'ملاحظة الحركة'); ?>"
                                                            >

                                                                <i data-lucide="message-square-text"></i>

                                                                عرض الملاحظة

                                                            </button>

                                                            <div class="my-1 h-px bg-border"></div>

                                                        <?php endif; ?>


                                                        <form
                                                            method="POST"
                                                            action="<?php echo e(route('clinic.payments.destroy', $row->row_id)); ?>"
                                                            onsubmit="return confirm('حذف هذا السجل؟')"
                                                        >

                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>

                                                            <button
                                                                type="submit"
                                                                class="dropdown-item danger"
                                                            >

                                                                <i data-lucide="trash-2"></i>

                                                                حذف الحركة

                                                            </button>

                                                        </form>

                                                    </div>

                                                </div>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>

                        </table>

                    </div>

                </div>


                
                <div class="space-y-3 md:hidden">

                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $isBooking = $row->source === 'booking';

                            $isExpense =
                                $row->type === 'expense';

                            $remaining =
                                $isBooking
                                    ? max(
                                        0,
                                        (float) $row->expected -
                                        (float) $row->amount
                                    )
                                    : 0;

                            $hasNote =
                                ! empty(
                                    trim(
                                        (string) ($row->notes ?? '')
                                    )
                                );
                        ?>


                        <div class="clinic-surface-card p-4">

                            <div class="mb-3 flex items-start justify-between gap-3">

                                <div class="min-w-0">

                                    <?php if(! empty($row->patient_id)): ?>

                                        <a
                                            href="<?php echo e(route('clinic.patients.show', $row->patient_id)); ?>"
                                            class="font-medium text-primary hover:underline"
                                        >
                                            <?php echo e($row->patient_name ?: '—'); ?>

                                        </a>

                                    <?php else: ?>

                                        <p class="font-medium">
                                            <?php echo e($row->patient_name ?: 'العيادة'); ?>

                                        </p>

                                    <?php endif; ?>


                                    <p class="mt-1 text-xs text-muted-foreground">

                                        <?php echo e($row->title ?: '—'); ?>


                                    </p>

                                </div>


                                <?php if($isExpense): ?>

                                    <span class="badge badge-danger shrink-0">
                                        مصروف
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-success shrink-0">
                                        إيراد
                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="grid grid-cols-2 gap-3 border-y border-border py-3">

                                <div>

                                    <p class="text-xs text-muted-foreground">
                                        التاريخ
                                    </p>

                                    <p class="mt-1 text-sm font-medium tabular-nums">

                                        <?php echo e(\Carbon\Carbon::parse($row->row_date)->translatedFormat('j M Y')); ?>


                                    </p>

                                </div>


                                <div>

                                    <p class="text-xs text-muted-foreground">
                                        المصدر
                                    </p>

                                    <p class="mt-1 text-sm font-medium">

                                        <?php echo e($isBooking ? 'من الحجز' : 'مسجل يدويًا'); ?>


                                    </p>

                                </div>

                            </div>


                            <div class="mt-3 space-y-2 text-sm">

                                <div class="flex items-center justify-between gap-3">

                                    <span class="text-muted-foreground">
                                        المبلغ
                                    </span>

                                    <span class="font-semibold tabular-nums <?php echo e($isExpense ? 'text-destructive' : ''); ?>">

                                        <?php echo e($isExpense ? '−' : ''); ?>


                                        <?php echo e($fmt($row->amount)); ?> ج.م

                                    </span>

                                </div>


                                <?php if($isBooking): ?>

                                    <div class="flex items-center justify-between gap-3">

                                        <span class="text-muted-foreground">
                                            الإجمالي
                                        </span>

                                        <span class="tabular-nums">
                                            <?php echo e($fmt($row->expected)); ?> ج.م
                                        </span>

                                    </div>


                                    <?php if($remaining > 0): ?>

                                        <div class="flex items-center justify-between gap-3">

                                            <span class="text-muted-foreground">
                                                المتبقي
                                            </span>

                                            <span class="badge badge-warning tabular-nums">
                                                <?php echo e($fmt($remaining)); ?> ج.م
                                            </span>

                                        </div>

                                    <?php endif; ?>

                                <?php endif; ?>

                            </div>


                            <div class="mt-4 flex gap-2 border-t border-border pt-3">

                                <?php if($isBooking): ?>

                                    <button
                                        type="button"
                                        class="btn btn-default flex-1"
                                        data-edit-payment
                                        data-id="<?php echo e($row->row_id); ?>"
                                        data-name="<?php echo e($row->patient_name); ?>"
                                        data-price="<?php echo e((float) $row->expected); ?>"
                                        data-paid="<?php echo e((float) $row->amount); ?>"
                                    >

                                        <i
                                            data-lucide="wallet"
                                            class="size-4"
                                        ></i>

                                        تعديل الدفع

                                    </button>

                                <?php else: ?>

                                    <button
                                        type="button"
                                        class="btn btn-default flex-1"
                                        data-pay-edit
                                        data-url="<?php echo e(route('clinic.payments.update', $row->row_id)); ?>"
                                        data-title="<?php echo e($row->title ?: 'الحركة'); ?>"
                                        data-amount="<?php echo e((float) $row->amount); ?>"
                                    >

                                        <i
                                            data-lucide="wallet"
                                            class="size-4"
                                        ></i>

                                        تعديل المبلغ

                                    </button>

                                    <?php if($hasNote): ?>

                                        <button
                                            type="button"
                                            class="btn btn-outline flex-1"
                                            data-payment-note
                                            data-note="<?php echo e($row->notes); ?>"
                                            data-title="<?php echo e($row->title ?: 'ملاحظة الحركة'); ?>"
                                        >

                                            <i
                                                data-lucide="message-square-text"
                                                class="size-4"
                                            ></i>

                                            الملاحظة

                                        </button>

                                    <?php endif; ?>


                                    <form
                                        method="POST"
                                        action="<?php echo e(route('clinic.payments.destroy', $row->row_id)); ?>"
                                        onsubmit="return confirm('حذف هذا السجل؟')"
                                    >

                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button
                                            type="submit"
                                            class="btn btn-destructive"
                                            aria-label="حذف الحركة"
                                        >

                                            <i
                                                data-lucide="trash-2"
                                                class="size-4"
                                            ></i>

                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            <?php else: ?>

                <?php if (isset($component)) { $__componentOriginal0b5ccf9b11eebc2718e227842e6d306f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0b5ccf9b11eebc2718e227842e6d306f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.banner.no_results','data' => ['logo' => 'fa-solid fa-magnifying-glass','title' => 'لا توجد حركات مالية','content' => 'لم يتم العثور على أي مدفوعات أو إيرادات أو مصروفات مطابقة للفترة والفلاتر المحددة.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.banner.no_results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo' => 'fa-solid fa-magnifying-glass','title' => 'لا توجد حركات مالية','content' => 'لم يتم العثور على أي مدفوعات أو إيرادات أو مصروفات مطابقة للفترة والفلاتر المحددة.']); ?>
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




            <div class="mt-4">
                <?php echo e($rows->links('vendor.pagination.custom')); ?>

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


    
    <div
        class="pe-modal"
        data-pay-edit-modal
        aria-hidden="true"
    >

        <div
            class="pe-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="pay-edit-title"
            dir="rtl"
        >

            <div class="pe-header">

                <div class="pe-title-wrap">

                    <div class="pe-icon">
                        <i
                            data-lucide="wallet"
                            class="size-5"
                        ></i>
                    </div>

                    <div class="min-w-0">

                        <h3
                            id="pay-edit-title"
                            class="truncate text-lg font-bold"
                        >
                            تعديل المبلغ
                        </h3>

                        <p
                            class="mt-1 truncate text-xs text-muted-foreground"
                            data-pay-edit-name
                        ></p>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn btn-icon"
                    data-pay-edit-close
                    aria-label="إغلاق"
                    title="إغلاق"
                >

                    <i
                        data-lucide="x"
                        class="size-5"
                    ></i>

                </button>

            </div>


            <form
                class="pe-body"
                data-pay-edit-form
                novalidate
            >

                <label
                    for="pay-edit-amount"
                    class="pe-label"
                >
                    المبلغ (ج.م)
                </label>

                <input
                    id="pay-edit-amount"
                    type="text"
                    inputmode="decimal"
                    name="amount"
                    dir="ltr"
                    autocomplete="off"
                    class="pe-input"
                >

                <p
                    class="pe-error hidden"
                    role="alert"
                    data-pay-edit-error
                ></p>

                <div class="pe-actions">

                    <button
                        type="submit"
                        class="pe-save"
                        data-pay-edit-submit
                    >
                        <i
                            data-lucide="save"
                            class="size-4"
                        ></i>

                        حفظ التعديل
                    </button>

                    <button
                        type="button"
                        class="pe-cancel"
                        data-pay-edit-close
                    >
                        إلغاء
                    </button>

                </div>

            </form>

        </div>

    </div>


    
    <div
        class="payment-note-modal"
        data-payment-note-modal
        aria-hidden="true"
    >

        <div
            class="payment-note-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="payment-note-modal-title"
            dir="rtl"
        >

            <div class="payment-note-header">

                <div class="payment-note-title-wrap">

                    <div class="payment-note-icon">
                        <i
                            data-lucide="notebook-pen"
                            class="size-5"
                        ></i>
                    </div>

                    <div class="min-w-0">

                        <h3
                            id="payment-note-modal-title"
                            class="truncate text-lg font-bold"
                        >
                            ملاحظة الحركة
                        </h3>

                        <p class="mt-1 text-xs text-muted-foreground">
                            التفاصيل الإضافية المسجلة مع الحركة المالية
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn btn-icon"
                    data-payment-note-close
                    aria-label="إغلاق"
                    title="إغلاق"
                >

                    <i
                        data-lucide="x"
                        class="size-5"
                    ></i>

                </button>

            </div>


            <div class="payment-note-body">

                <div
                    class="payment-note-content"
                    data-payment-note-content
                ></div>

                <div
                    class="payment-note-meta"
                    data-payment-note-meta
                ></div>

            </div>

        </div>

    </div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('extra_java'); ?>

    <script src="<?php echo e(asset('js/clinic/patient_search.js')); ?>"></script>

    
    <script>
        window.BookingPageConfig = window.BookingPageConfig || {
            csrfToken: <?php echo json_encode(csrf_token(), 15, 512) ?>,
            bookingsBaseUrl: <?php echo json_encode(url('/clinic/bookings'), 15, 512) ?>,
        };
    </script>

    <script src="<?php echo e(asset('js/clinic/booking-index.js')); ?>"></script>
    <script src="<?php echo e(asset('js/clinic/clinic-payments.js')); ?>"></script>
    <script src="<?php echo e(asset('js/clinic/payment-edit.js')); ?>"></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('doctor.layouts.app_clinc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\end\resources\views/doctor/clinic/finances/index.blade.php ENDPATH**/ ?>