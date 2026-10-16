<?php $__env->startSection('title', config('app.name') . ' | ' . trans('seo.about_title', [], 'ar')); ?>
<?php $__env->startSection('meta_description', trans('seo.about_desc', ['app' => config('app.name')], 'ar')); ?>
<?php $__env->startPush('jsonld'); ?>
<?php echo $__env->make('home.layout._jsonld', ['data' => \App\Support\JsonLd::page('about')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <main>


<?php if (isset($component)) { $__componentOriginald36d3951f1394463954edb61ffc76839 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald36d3951f1394463954edb61ffc76839 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home.hero.firsthero','data' => ['nav' => 'من نحن','title' => 'نُسهل عليك الوصول','titleContinue' => 'لطبيبك المفضل','note1' => 'بحث سريع','anser1' => 'حسب التخصص والمكان','note2' => 'معلومات منظمة','anser2' => 'تجربة أوضح للمستخدم']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home.hero.firsthero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nav' => 'من نحن','title' => 'نُسهل عليك الوصول','title_continue' => 'لطبيبك المفضل','note1' => 'بحث سريع','anser1' => 'حسب التخصص والمكان','note2' => 'معلومات منظمة','anser2' => 'تجربة أوضح للمستخدم']); ?>
    <?php echo e(config('app.name')); ?> منصة رقمية تساعدك على اكتشاف الأطباء والتخصصات والخدمات الطبية بسهولة، من خلال تجربة بسيطة ومنظمة تساعدك توصل للمعلومة اللي محتاجها بسهولة.
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald36d3951f1394463954edb61ffc76839)): ?>
<?php $attributes = $__attributesOriginald36d3951f1394463954edb61ffc76839; ?>
<?php unset($__attributesOriginald36d3951f1394463954edb61ffc76839); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald36d3951f1394463954edb61ffc76839)): ?>
<?php $component = $__componentOriginald36d3951f1394463954edb61ffc76839; ?>
<?php unset($__componentOriginald36d3951f1394463954edb61ffc76839); ?>
<?php endif; ?>




        <section class="section">

            <div class="container">


                <div class="section-head">

                    <span>
لماذا <?php echo e(config('app.name')); ?>؟
                    </span>

                    <h2>
                        كل اللي تحتاجه في مكان واحد
                    </h2>

                    <p>
                        هدفنا نجعل الوصول للمعلومات الطبية أسهل وأوضح.
                    </p>

                </div>



                <div class="features-grid">


                    <article class="feature-card">

                        <div class="feature-icon">

                            <i class="fa-solid fa-magnifying-glass"></i>

                        </div>

                        <h3>
                            بحث وتنظيم
                        </h3>

                        <p>
                            ابحث عن الطبيب بالتخصص والمكان
                            بطريقة سريعة ومنظمة.
                        </p>

                    </article>



                    <article class="feature-card">

                        <div class="feature-icon">

                            <i class="fa-solid fa-user-doctor"></i>

                        </div>

                        <h3>
                            دليل طبي متنوع
                        </h3>

                        <p>
                            استعرض الأطباء والتخصصات المختلفة
                            من خلال صفحة واضحة وسهلة.
                        </p>

                    </article>



                    <article class="feature-card">

                        <div class="feature-icon">

                            <i class="fa-solid fa-mobile-screen-button"></i>

                        </div>

                        <h3>
                            تجربة بسيطة
                        </h3>

                        <p>
                            تصميم مريح يعمل بشكل جيد على
                            الكمبيوتر والموبايل.
                        </p>

                    </article>


                </div>

            </div>

        </section>





        <section class="section mission-section">

            <div class="container mission-content">


                <div class="mission-visual">

                    <div class="mission-icon-box">

                        <i class="fa-solid fa-heart-pulse"></i>

                    </div>

                </div>



                <div class="mission-text">


                    <span class="section-badge">

                        <i class="fa-solid fa-bullseye"></i>

                        رؤيتنا

                    </span>


                    <h2>

                        نجعل الوصول للرعاية الطبية

                        <span>
                            أسهل وأوضح
                        </span>

                    </h2>


                    <p>

                        نبني المنصة على مبدأ بسيط: تمكين المستخدم من الوصول إلى المعلومات التي يحتاج إليها بسهولة وسرعة، دون
                        إضاعة الوقت في البحث عنها.

                    </p>


                    <p>
                        لذلك نحرص على تنظيم بيانات الأطباء والتخصصات والمناطق  وتقديمها من خلال تجربة استخدام واضحة
                        وسهلة.
                    </p>


                    <ul class="mission-list">

                        <li>

                            <i class="fa-solid fa-check"></i>

                            واجهة سهلة وواضحة

                        </li>


                        <li>

                            <i class="fa-solid fa-check"></i>

                            تنظيم أفضل للمعلومات

                        </li>


                        <li>

                            <i class="fa-solid fa-check"></i>

                            تجربة مناسبة للموبايل والكمبيوتر

                        </li>


                        <li>

                            <i class="fa-solid fa-check"></i>

                            تطوير مستمر للمنصة

                        </li>

                    </ul>


                </div>

            </div>

        </section>




        <section class="company-section">

            <div class="container">


                <div class="company-card">


                    <div class="company-content">


                        <span class="company-label">

                            <i class="fa-solid fa-code"></i>

                            تم تصميم وتطوير المنصة بواسطة شركه

                        </span>


                        <h2>

                            MK SOFT

                        </h2>


                        <p>

                نصمّم ونطوّر مواقع وأنظمة ويب احترافية تساعد الشركات والأطباء وأصحاب المشاريع على تحويل أفكارهم إلى منتجات رقمية متكاملة.

                        </p>


                        <div class="company-services">

                            <span>

                                <i class="fa-solid fa-check"></i>

                                مواقع شركات

                            </span>

                            <span>

                                <i class="fa-solid fa-check"></i>

                                أنظمة إدارية

                            </span>

                            <span>

                                <i class="fa-solid fa-check"></i>

                                مواقع طبية

                            </span>

                            <span>

                                <i class="fa-solid fa-check"></i>

                                متاجر إلكترونية

                            </span>

                        </div>

                        <a href="<?php echo e(route('contact.index')); ?>" class="company-button">
                            عندك فكرة؟ خلينا ننفذها

                            <i class="fa-solid fa-arrow-left"></i>
                        </a>


                    </div>



                    <div class="company-visual">


                        <div class="company-circle">

                            <div class="company-logo-box">

                                &lt;/&gt;

                            </div>

                        </div>


                        <div class="company-small-card">

                            <i class="fa-solid fa-circle-check"></i>

                            <span>
                                نحول فكرتك إلى منتج
                            </span>

                        </div>


                    </div>


                </div>

            </div>

        </section>



    </main>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('home.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Desktop\end\resources\views/home/info/about.blade.php ENDPATH**/ ?>