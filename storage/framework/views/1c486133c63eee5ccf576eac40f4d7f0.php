

<div class="profile-form">

    <div class="profile-form-header">
        <div>
            <h2>الأطباء المفضلين</h2>
            <p>الأطباء الذين قمت بإضافتهم إلى قائمة المفضلة.</p>
        </div>
    </div>

    <?php if($favorites->isNotEmpty()): ?>

        <div class="favorites-grid">

            <?php $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $doctorImageExists =
                        $doctor->hasFeature('subscription') &&
                        filled($doctor->doctor_image) &&
                        \Illuminate\Support\Facades\Storage::disk('public')->exists($doctor->doctor_image);

                    $specialtyName = $doctor->specialty?->title ?? $doctor->specialty?->name;
                ?>

                <div class="favorite-doctor-card">

                    <form method="POST" action="<?php echo e(route('favorites.toggle', $doctor->id)); ?>"
                        class="favorite-remove-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="favorite-remove-button" title="إزالة من المفضلة"
                            aria-label="إزالة من المفضلة">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </form>

                    <div class="favorite-doctor-image">
                        <?php if($doctorImageExists): ?>
                            <img src="<?php echo e(asset('storage/' . $doctor->doctor_image)); ?>" alt="<?php echo e($doctor->user?->name); ?>">
                        <?php else: ?>
                            <i class="fa-solid fa-user-doctor"></i>
                        <?php endif; ?>
                    </div>

                    <div class="favorite-doctor-info">

                        <h3>د. <?php echo e($doctor->user?->name ?? 'طبيب'); ?></h3>

                        <?php if($specialtyName): ?>
                            <p>
                                <i class="fa-solid fa-stethoscope"></i>
                                <?php echo e($specialtyName); ?>

                            </p>
                        <?php endif; ?>

                        <?php if($doctor->area?->name): ?>
                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo e($doctor->area->name); ?>

                            </p>
                        <?php endif; ?>

                        <?php if(filled($doctor->consultation_price)): ?>
                            <p class="favorite-price">
                                <i class="fa-solid fa-money-bill-wave"></i>
                                سعر الكشف:
                                <strong><?php echo e(number_format($doctor->consultation_price)); ?> جنيه</strong>
                            </p>
                        <?php endif; ?>

                    </div>

                    <div class="favorite-doctor-actions">

                        <a href="<?php echo e(route('doctors.show', $doctor->id)); ?>" class="favorite-view-button">
                            <i class="fa-solid fa-eye"></i>
                            عرض الطبيب
                        </a>

                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

        <?php if($favorites instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator): ?>
            <div class="mt-4"><?php echo e($favorites->links('vendor.pagination.custom')); ?></div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">

            <div class="empty-state-icon favorite-empty">
                <i class="fa-regular fa-heart"></i>
            </div>

            <h3>لا توجد أطباء مفضلين</h3>

            <p>لم تقم بإضافة أي طبيب إلى المفضلة حتى الآن.</p>

        </div>

    <?php endif; ?>

</div>
<?php /**PATH C:\Users\DELL\Desktop\end\resources\views/settings/sections/favorites.blade.php ENDPATH**/ ?>