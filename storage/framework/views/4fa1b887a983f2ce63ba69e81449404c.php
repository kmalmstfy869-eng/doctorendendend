<?php $__env->startSection('title', config('app.name') . ' | ملفك الشخصي'); ?>

<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('settings.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('home.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\end\resources\views/home/profile/profile.blade.php ENDPATH**/ ?>