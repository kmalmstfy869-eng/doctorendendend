<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/settings.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('title', 'دليل الأطباء | ملفك الشخصي'); ?>

<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('settings.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('doctor.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/dashboard/profile/profile.blade.php ENDPATH**/ ?>