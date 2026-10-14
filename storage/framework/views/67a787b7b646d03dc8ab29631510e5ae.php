<?php $__env->startSection('title', 'ملفي الطبي | لوحة تحكم الطبيب'); ?>

<?php $__env->startPush('extra_style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/home/doctor_details.css')); ?>">

    <style>
        .med-view-only-action {
            cursor: pointer;
        }

        /* ===== Placeholder الصورة ===== */
        .med-profile-page .med-doctor-image-wrap .med-doctor-image-placeholder {
            width: 100%;
            height: 100%;
            min-height: 0;
            padding: 0 20px;
            border-radius: inherit;
        }

        .med-profile-page .med-doctor-image-wrap .med-placeholder-icon {
            position: relative;
            z-index: 1;
            width: 84px;
            height: 84px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff;
            color: #2563eb;
            font-size: 34px;
            line-height: 1;
            box-shadow: 0 14px 32px rgba(15, 23, 42, .09);
        }

        .med-profile-page .med-doctor-image-wrap .med-placeholder-icon i {
            display: inline-block;
            font-size: 34px;
            line-height: 1;
            color: #2563eb;
        }

        body.dark .med-profile-page .med-doctor-image-wrap .med-placeholder-icon {
            background: #1c2939;
        }

        body.dark .med-profile-page .med-doctor-image-wrap .med-placeholder-icon i {
            color: #63aaf2;
        }

        /* ===== Toast ===== */
        .med-view-toast {
            position: fixed;
            left: 50%;
            bottom: 28px;
            z-index: 10000;

            display: inline-flex;
            align-items: center;
            gap: 10px;

            max-width: calc(100% - 28px);
            padding: 13px 20px;

            background: #172337;
            color: #fff;
            border-radius: 14px;

            font-size: 13px;
            font-weight: 800;
            direction: rtl;

            box-shadow: 0 14px 40px rgba(0, 0, 0, .28);

            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(-50%, 18px);

            transition:
                opacity .25s ease,
                transform .25s ease,
                visibility .25s ease;
        }

        .med-view-toast i {
            color: #60a5fa;
            font-size: 16px;
            flex: 0 0 auto;
        }

        .med-view-toast.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        body.dark .med-view-toast {
            background: #1c2939;
            border: 1px solid rgba(255, 255, 255, .1);
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $doctorImageExists =
            $doctor->hasFeature('subscription') &&
            !empty($doctor?->doctor_image) &&
            \Illuminate\Support\Facades\Storage::disk('public')->exists($doctor->doctor_image);

        $existingClinicImages = collect($doctor?->clinic_images ?? [])
            ->filter(fn($img) => \Illuminate\Support\Facades\Storage::disk('public')->exists($img))
            ->values();

        $mapEmbed = $mapSrc ?? $doctor?->google_maps_url;

        $averageRating = $doctor?->rating?->avg('rating') ?? 0;

        $ratingsTotal = method_exists($ratings, 'total') ? $ratings->total() : $ratings->count();

        $sampleDay = now()->locale('ar')->translatedFormat('l d F');
    ?>

    <main class="med-profile-page">

        <div class="med-container">

            
            <div class="breadcrumb">

                <span>
                    الرئيسية
                </span>

                <i class="fa-solid fa-chevron-left"></i>

                <span>
                    الاطباء
                </span>

                <i class="fa-solid fa-chevron-left"></i>

                <span>
                    تفاصيل الطبيب
                </span>

            </div>


            
            <section class="med-doctor-hero">

                <div class="med-doctor-main">

                    
                    <div class="med-doctor-image-wrap">

                        <?php if($doctorImageExists): ?>
                            <img src="<?php echo e(asset('storage/' . $doctor->doctor_image)); ?>" alt="د.<?php echo e($doctor_name); ?>"
                                class="med-doctor-image">

                            <span class="med-verified-badge">

                                <i class="fa-solid fa-circle-check"></i>

                                طبيب موثوق

                            </span>
                        <?php else: ?>
                            <div class="med-doctor-image-placeholder">

                                <div class="med-placeholder-icon">

                                    <i class="fa-solid fa-user-doctor"></i>

                                </div>

                                <strong>
                                    صورة الطبيب غير متاحة
                                </strong>

                                <span>
                                    لم يتم إضافة صورة للملف الطبي
                                </span>

                            </div>
                        <?php endif; ?>

                    </div>


                    
                    <div class="med-doctor-info">

                        <div class="med-doctor-name-row">

                            <div>

                                <span class="med-doctor-label">
                                    الملف الطبي
                                </span>

                                <h1 class="med-doctor-name">

                                    <span class="med-doctor-name-icon">

                                        <i class="fa-solid fa-user-doctor"></i>

                                    </span>

                                    <span>
                                        د. <?php echo e($doctor_name ?? 'اسم الطبيب'); ?>

                                    </span>

                                </h1>

                                <p class="med-doctor-job">
                                    <?php echo e($doctor?->specialty?->title); ?>

                                </p>

                            </div>


                            <div class="med-doctor-buttons">

                                <button type="button" class="med-share-button med-view-only-action"
                                    aria-label="مشاركة الصفحة" title="مشاركة الصفحة">

                                    <i class="fa-solid fa-share-nodes"></i>

                                </button>

                                <button type="button" class="med-favorite-button med-view-only-action"
                                    aria-label="المفضلة" title="المفضلة">

                                    <i class="fa-regular fa-heart"></i>

                                </button>

                            </div>

                        </div>


                        
                        <div class="med-doctor-meta">

                            <?php if($doctor->hasFeature('subscription')): ?>
                                <span>

                                    <i class="fa-solid fa-star"></i>

                                    <?php echo e(number_format($averageRating, 1)); ?>


                                    <small>
                                        (<?php echo e($doctor?->rating?->count()); ?> تقييم)
                                    </small>

                                </span>
                            <?php endif; ?>


                            <span>

                                <i class="fa-solid fa-briefcase"></i>

                                <?php echo e($doctor?->experience); ?>


                                سنة خبرة

                            </span>


                            <span>

                                <i class="fa-solid fa-location-dot"></i>

                                <?php echo e($doctor?->area?->name); ?>


                            </span>

                        </div>


                        
                        <div class="med-doctor-actions">

                            <a href="javascript:void(0)" class="med-primary-action med-view-only-action">

                                <i class="fa-solid fa-phone"></i>

                                اتصل بالعيادة

                            </a>


                            <a href="javascript:void(0)" class="med-whatsapp-action med-view-only-action">

                                <i class="fa-brands fa-whatsapp"></i>

                                تواصل عبر واتساب

                            </a>


                            <?php if($doctor->hasFeature('booking')): ?>
                                <a href="javascript:void(0)" class="med-book-now-action med-view-only-action">

                                    <i class="fa-regular fa-calendar-check"></i>

                                    احجز الآن

                                </a>
                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </section>



            <div class="med-profile-layout">

                <div class="med-profile-content">


                    
                    <section class="med-content-card">

                        <div class="med-card-title">

                            <div class="med-card-title-icon">

                                <i class="fa-solid fa-user-doctor"></i>

                            </div>

                            <div>

                                <h2>
                                    نبذة عن الطبيب
                                </h2>

                                <p>
                                    معلومات وخبرة الطبيب
                                </p>

                            </div>

                        </div>


                        <p class="med-about-text">
                            <?php echo e($doctor?->bio); ?>

                        </p>

                    </section>



                    
                    <?php if(!empty($doctor?->working_hours)): ?>
                        <section class="med-content-card med-working-hours-card">

                            <div class="med-card-title">

                                <div class="med-card-title-icon">

                                    <i class="fa-regular fa-clock"></i>

                                </div>

                                <div>

                                    <span class="med-section-kicker">
                                        مواعيد العيادة
                                    </span>

                                    <h2>
                                        مواعيد العمل
                                    </h2>

                                    <p>
                                        مواعيد استقبال المرضى داخل العيادة
                                    </p>

                                </div>

                            </div>


                            <div class="med-working-hours-box">

                                <div class="med-working-hours-icon">

                                    <i class="fa-regular fa-calendar-days"></i>

                                </div>

                                <div class="med-working-hours-content">

                                    <strong>
                                        مواعيد العيادة
                                    </strong>

                                    <p>
                                        <?php echo e($doctor?->working_hours); ?>

                                    </p>

                                </div>

                            </div>

                        </section>
                    <?php endif; ?>



                    
                    <?php if($doctor->hasFeature('subscription') && !empty($doctor?->services)): ?>
                        <section class="med-content-card">

                            <div class="med-card-title">

                                <div class="med-card-title-icon">

                                    <i class="fa-solid fa-stethoscope"></i>

                                </div>

                                <div>

                                    <span class="med-section-kicker">
                                        الخدمات الطبية
                                    </span>

                                    <h2>
                                        الخدمات الطبية
                                    </h2>

                                    <p>
                                        أهم الخدمات المتاحة داخل العيادة
                                    </p>

                                </div>

                            </div>


                            <div class="med-services-grid">

                                <?php $__currentLoopData = $doctor?->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="med-service-card">

                                        <div class="med-service-icon">

                                            <i class="fa-solid fa-heart-pulse"></i>

                                        </div>

                                        <div>

                                            <h3>
                                                <?php echo e($item); ?>

                                            </h3>

                                        </div>

                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>

                        </section>
                    <?php endif; ?>



                    
                    <?php if($doctor->hasFeature('subscription') && $existingClinicImages->isNotEmpty()): ?>
                        <section class="med-content-card">

                            <div class="med-card-title">

                                <div class="med-card-title-icon">

                                    <i class="fa-solid fa-images"></i>

                                </div>

                                <div>

                                    <span class="med-section-kicker">
                                        <?php echo e($doctor?->clinic_name); ?>

                                    </span>

                                    <h2>
                                        صور العيادة
                                    </h2>

                                    <p>
                                        تعرف على مكان العيادة وتجهيزاتها
                                    </p>

                                </div>

                            </div>


                            <div class="med-gallery">
                                <?php $__currentLoopData = $existingClinicImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="med-gallery-image med-view-only-action <?php echo e($loop->first ? 'med-gallery-large' : ''); ?>"
                                        data-image="<?php echo e(asset('storage/' . $image)); ?>">

                                        <img src="<?php echo e(asset('storage/' . $image)); ?>" alt="صورة العيادة" loading="lazy">

                                        <div class="med-image-overlay">
                                            <i class="fa-solid fa-expand"></i>
                                        </div>

                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>

                        </section>
                    <?php endif; ?>



                    
                    <?php if($doctor->hasFeature('booking')): ?>
                        <section class="med-content-card med-booking-card" id="med-booking">

                            <div class="med-card-title">

                                <div class="med-card-title-icon">

                                    <i class="fa-regular fa-calendar-check"></i>

                                </div>

                                <div>

                                    <span class="med-section-kicker">
                                        حجز إلكتروني
                                    </span>

                                    <h2>
                                        حجز موعد
                                    </h2>

                                    <p>
                                        اختر اليوم ثم اختر الساعة المناسبة لك
                                    </p>

                                </div>

                            </div>


                            <div class="med-booking-info">

                                <div>

                                    <strong>
                                        المواعيد المتاحة
                                    </strong>

                                    <span>
                                        اختر اليوم لعرض جميع المواعيد المتاحة
                                    </span>

                                </div>

                                <div class="med-booking-available">

                                    <i class="fa-solid fa-circle"></i>

                                    متاح للحجز

                                </div>

                            </div>



                            <div class="med-days-list">

                                <div class="med-day-accordion active" data-day-index="0">

                                    <button type="button" class="med-day-header med-view-only-action">

                                        <div class="med-day-info">

                                            <span class="med-day-name">
                                                اليوم
                                            </span>

                                            <strong>
                                                <?php echo e($sampleDay); ?>

                                            </strong>

                                        </div>


                                        <div class="med-day-header-meta">

                                            <span>
                                                20 موعد
                                            </span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </div>

                                    </button>


                                    <div class="med-day-times">

                                        <?php $__currentLoopData = ['04:00 م', '04:30 م', '05:00 م', '05:30 م', '06:00 م', '06:30 م', '07:00 م', '07:30 م', '08:00 م', '08:30 م', '09:00 م', '09:30 م', '10:00 م', '10:30 م', '11:00 م', '11:30 م', '12:00 ص', '12:30 ص', '01:00 ص', '01:30 ص']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $isExpired = $index < 2;
                                                $isBooked = !$isExpired && $index === 3;
                                            ?>

                                            <button type="button"
                                                class="med-slot-button med-view-only-action <?php echo e($isBooked ? 'booked' : ''); ?> <?php echo e($isExpired ? 'expired' : ''); ?>"
                                                aria-disabled="<?php echo e($isBooked || $isExpired ? 'true' : 'false'); ?>">

                                                <span class="med-slot-time">
                                                    <?php echo e($time); ?>

                                                </span>

                                                <?php if($isBooked): ?>
                                                    <span class="med-slot-booked-label">
                                                        محجوز
                                                    </span>
                                                <?php elseif($isExpired): ?>
                                                    <span class="med-slot-expired-label">
                                                        انتهى
                                                    </span>
                                                <?php endif; ?>

                                            </button>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>

                                </div>

                            </div>



                            
                            <div class="med-selected-appointment">

                                <div class="med-selected-info">

                                    <div class="med-selected-icon">

                                        <i class="fa-regular fa-calendar-check"></i>

                                    </div>

                                    <div>

                                        <span>
                                            الموعد المختار
                                        </span>

                                        <strong id="medSelectedText">
                                            لم يتم اختيار موعد بعد
                                        </strong>

                                    </div>

                                </div>


                                <button type="button" class="med-confirm-button med-view-only-action"
                                    id="medConfirmBooking">

                                    تأكيد الحجز

                                    <i class="fa-solid fa-arrow-left"></i>

                                </button>

                            </div>

                        </section>
                    <?php endif; ?>



                    
                    <?php if($doctor->hasFeature('subscription') && !empty($doctor?->rating)): ?>
                        <section class="med-content-card">

                            <div class="med-card-title">

                                <div class="med-card-title-icon">

                                    <i class="fa-solid fa-star"></i>

                                </div>

                                <div>

                                    <span class="med-section-kicker">
                                        آراء المرضى
                                    </span>

                                    <h2>
                                        تقييمات المرضى
                                    </h2>

                                    <p>
                                        تجارب وآراء المرضى السابقين
                                    </p>

                                </div>

                            </div>


                            <div class="med-review-summary">

                                <div class="med-big-rating">

                                    <strong>
                                        <?php echo e(number_format($averageRating, 1)); ?>

                                    </strong>

                                    <div class="med-review-stars">

                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= floor($averageRating)): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>

                                    </div>

                                    <span>
                                        من 5
                                    </span>

                                </div>


                                <div class="med-review-summary-text">

                                    <?php
                                        $ratingText = match (true) {
                                            $averageRating >= 4 => 'تقييم ممتاز',
                                            $averageRating >= 3 => 'تقييم جيد جدًا',
                                            $averageRating >= 2 => 'تقييم جيد',
                                            $averageRating > 0 => 'تقييم ضعيف',
                                            default => 'لا يوجد تقييم',
                                        };
                                    ?>

                                    <h3>
                                        <?php echo e($ratingText); ?>

                                    </h3>

                                    <p>

                                        بناءً على

                                        <?php echo e($doctor?->rating?->count()); ?>


                                        تقييم من المرضى.

                                    </p>

                                </div>

                            </div>



                            
                            <div id="medReviewForm">

                                <div class="med-review-field">

                                    <label>
                                        تقييمك
                                    </label>


                                    <div class="med-star-rating">

                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <button type="button" class="med-view-only-action"
                                                data-rating="<?php echo e($i); ?>" aria-label="<?php echo e($i); ?> نجوم">

                                                <i class="fa-solid fa-star"></i>

                                            </button>
                                        <?php endfor; ?>


                                        <span id="medRatingLabel">
                                            اختر التقييم
                                        </span>

                                    </div>

                                </div>


                                <div class="med-review-field">

                                    <label>
                                        اكتب تجربتك
                                    </label>


                                    <textarea class="med-review-textarea med-view-only-action" placeholder="اكتب رأيك وتجربتك مع الطبيب..." readonly></textarea>

                                </div>


                                <button type="button" class="med-submit-review med-view-only-action">

                                    <i class="fa-solid fa-paper-plane"></i>

                                    إرسال التقييم

                                </button>

                            </div>



                            
                            <div class="med-reviews-list" id="reviews">

                                <div class="med-reviews-list-head">
                                    <h3>آراء المرضى</h3>
                                    <span class="med-reviews-count"><?php echo e($ratingsTotal); ?></span>
                                </div>

                                <?php $__empty_1 = true; $__currentLoopData = $ratings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <article class="med-review-item">

                                        <header class="med-review-head">

                                            <div class="med-review-user">

                                                <div class="med-user-avatar">
                                                    <?php echo e(mb_substr($rating?->user?->name ?? 'م', 0, 1)); ?>

                                                </div>

                                                <div class="med-review-user-info">
                                                    <h4><?php echo e($rating?->user?->name ?? 'مستخدم'); ?></h4>
                                                    <time><?php echo e($rating?->created_at?->diffForHumans()); ?></time>
                                                </div>

                                            </div>

                                            <div class="med-review-stars">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i
                                                        class="<?php echo e($i <= $rating?->rating ? 'fa-solid' : 'fa-regular'); ?> fa-star"></i>
                                                <?php endfor; ?>
                                            </div>

                                        </header>

                                        <?php if(!empty($rating?->comment)): ?>
                                            <p class="med-review-comment"><?php echo e($rating?->comment); ?></p>
                                        <?php endif; ?>

                                    </article>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="med-no-reviews">
                                        <i class="fa-regular fa-star"></i>
                                        <h3>لا توجد تقييمات حتى الآن</h3>
                                        <p>كن أول شخص يقيّم هذا الطبيب.</p>
                                    </div>
                                <?php endif; ?>

                                <?php if(method_exists($ratings, 'hasPages') && $ratings->hasPages()): ?>
                                    <div class="med-reviews-pagination">
                                        <?php echo e($ratings->withQueryString()->fragment('reviews')->links('vendor.pagination.custom')); ?>

                                    </div>
                                <?php endif; ?>

                            </div>

                        </section>
                    <?php endif; ?>

                </div>



                
                <aside class="med-profile-sidebar">


                    
                    <section class="med-sidebar-card med-contact-card">

                        <div class="med-sidebar-heading">

                            <div class="med-sidebar-icon">

                                <i class="fa-solid fa-headset"></i>

                            </div>

                            <div>

                                <h3>
                                    تواصل مع العيادة
                                </h3>

                                <p>
                                    تواصل معنا مباشرة
                                </p>

                            </div>

                        </div>


                        <a href="javascript:void(0)" class="med-sidebar-contact phone med-view-only-action">

                            <div>

                                <i class="fa-solid fa-phone"></i>

                            </div>

                            <span>

                                <small>
                                    اتصل بالعيادة
                                </small>

                                <strong>
                                    <?php echo e($doctor?->phone); ?>

                                </strong>

                            </span>

                            <i class="fa-solid fa-chevron-left"></i>

                        </a>


                        <button type="button" class="med-copy-number med-view-only-action">

                            <i class="fa-regular fa-copy"></i>

                            نسخ رقم الهاتف

                        </button>


                        <a href="javascript:void(0)" class="med-sidebar-contact whatsapp med-view-only-action">

                            <div>

                                <i class="fa-brands fa-whatsapp"></i>

                            </div>

                            <span>

                                <small>
                                    تواصل عبر
                                </small>

                                <strong>
                                    واتساب
                                </strong>

                            </span>

                            <i class="fa-solid fa-chevron-left"></i>

                        </a>

                    </section>



                    
                    <section class="med-sidebar-card" id="med-clinic">

                        <div class="med-sidebar-heading">

                            <div class="med-sidebar-icon">

                                <i class="fa-solid fa-hospital"></i>

                            </div>

                            <div>

                                <h3>
                                    معلومات العيادة
                                </h3>

                                <p>
                                    مكان العيادة وموقعها
                                </p>

                            </div>

                        </div>


                        <h4 class="med-clinic-name">
                            <?php echo e($doctor?->clinic_name); ?>

                        </h4>


                        <div class="med-address">

                            <i class="fa-solid fa-location-dot"></i>

                            <span>
                                <?php echo e($doctor?->address); ?>

                            </span>

                        </div>


                        <div class="med-address">

                            <i class="fa-regular fa-clock"></i>

                            <span>
                                <?php echo e($doctor?->working_hours); ?>

                            </span>

                        </div>


                        <?php if(!empty($mapEmbed) && $doctor->hasFeature('subscription')): ?>
                            <div class="med-map-box">
                                <iframe src="<?php echo e($mapEmbed); ?>" loading="lazy" allowfullscreen></iframe>
                            </div>

                            <a href="javascript:void(0)" class="med-map-button med-view-only-action">
                                <i class="fa-solid fa-location-arrow"></i>
                                فتح الموقع على الخريطة
                            </a>
                        <?php endif; ?>

                    </section>



                    
                    <section class="med-sidebar-card med-price-card">

                        <span>
                            سعر الكشف
                        </span>

                        <strong>

                            <?php echo e($doctor?->consultation_price); ?>


                            <small>
                                جنيه
                            </small>

                        </strong>

                        <p>
                            شامل الاستشارة الطبية
                        </p>


                        <?php if($doctor->hasFeature('booking')): ?>
                            <a href="javascript:void(0)" class="med-book-sidebar med-view-only-action">

                                احجز موعدك الآن

                                <i class="fa-solid fa-arrow-left"></i>

                            </a>
                        <?php endif; ?>

                    </section>

                </aside>

            </div>

        </div>

    </main>


    
    <div class="med-image-modal" id="medImageModal">

        <button type="button" class="med-close-modal" id="medCloseModal">

            <i class="fa-solid fa-xmark"></i>

        </button>


        <img src="" alt="صورة العيادة" id="medModalImage">

    </div>


    
    <div class="med-view-toast" id="medViewToast" role="status" aria-live="polite">
        <i class="fa-solid fa-circle-info"></i>
        <span>هذه الصفحة للعرض فقط</span>
    </div>

    <script>
        (function() {
            var toast = document.getElementById('medViewToast');
            var timer = null;

            function showToast() {
                toast.classList.add('show');
                clearTimeout(timer);
                timer = setTimeout(function() {
                    toast.classList.remove('show');
                }, 2200);
            }

            document.addEventListener('click', function(e) {
                var target = e.target.closest('.med-view-only-action');

                if (!target) {
                    return;
                }

                e.preventDefault();
                e.stopPropagation();
                showToast();
            }, true);
        })();
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('doctor.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\doctors-ai-antigravity\resources\views/doctor/dashboard/doctor_profile/show.blade.php ENDPATH**/ ?>