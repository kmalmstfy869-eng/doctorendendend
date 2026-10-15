<footer class="footer">


    <div class="footer-brand">

        <strong>
              <?php echo e(config('app.name')); ?>

        </strong>

        <p>
            إدارة ظهورك الطبي، تطوير ملفك،
            ومتابعة أداء صفحتك من مكان واحد.
        </p>

    </div>


    <div class="footer-col">

        <strong>
            حسابي
        </strong>

        <a href="<?php echo e(route('doctor.profile.show')); ?>">
            الملف الشخصي
        </a>

        <a href="<?php echo e(route('doctor.profile_doctor')); ?>">
            الإعدادات
        </a>

        <a href="<?php echo e(route('doctor.subscription')); ?>">
            الاشتراك
        </a>

    </div>


    <div class="footer-col">

        <strong>
            تواصل معنا
        </strong>




            <a href="<?php echo e(App\Support\Whatsapp::link(null)); ?>" target="_blank" rel="noopener noreferrer" class="whatsapp-box">

                <span class="whatsapp-icon">
                    ☎
                </span>

                تواصل معنا عبر واتساب

            </a>



    </div>


    <div class="footer-copy">

        © <?php echo e(date('Y')); ?>

    <?php echo e(config('app.name')); ?>— جميع الحقوق محفوظة

    </div>

</footer>

<script src="<?php echo e(asset('js/app_doctor.js')); ?>"></script>
<script src="<?php echo e(asset('js/doctor_details.js')); ?>"></script>
<script src="<?php echo e(asset('js/components/gallery.js')); ?>"></script>
    <script src="<?php echo e(asset('sw.js')); ?>"></script>
    <script src="<?php echo e(asset('js/push-notifications.js')); ?>"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.16.2/dist/cdn.min.js" integrity="sha384-hTDKg8MgHALzleab34+W1b6UpW6tektVmHXleL5Ztz8x2WFIJeaJp6ixjNBjbrDY" crossorigin="anonymous"></script>
 <?php echo $__env->yieldPushContent('scripts'); ?>
 <?php echo $__env->yieldPushContent('extra_scripts'); ?>
 <?php echo $__env->yieldPushContent('extra_java'); ?>
</body>

</html>
<?php /**PATH C:\Users\DELL\Desktop\end\resources\views/components/doctor/dashboard/footer.blade.php ENDPATH**/ ?>