@extends('home.layout.app')

@section('title', config('app.name') . ' | ' . trans('seo.about_title', [], 'ar'))
@section('meta_description', trans('seo.about_desc', ['app' => config('app.name')], 'ar'))
@push('jsonld')
@include('home.layout._jsonld', ['data' => \App\Support\JsonLd::page('about')])
@endpush

@section('content')

    <main>


<x-home.hero.firsthero
    nav="من نحن"
    title="نُسهل عليك الوصول"
    title_continue="لطبيبك المفضل"
    note1="بحث سريع"
    anser1="حسب التخصص والمكان"
    note2="معلومات منظمة"
    anser2="تجربة أوضح للمستخدم"
>
    {{ config('app.name') }} منصة رقمية تساعدك على اكتشاف الأطباء والتخصصات والخدمات الطبية بسهولة، من خلال تجربة بسيطة ومنظمة تساعدك توصل للمعلومة اللي محتاجها بسهولة.
</x-home.hero.firsthero>




        <section class="section">

            <div class="container">


                <div class="section-head">

                    <span>
لماذا {{ config('app.name') }}؟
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

                        <a href="{{ route('contact.index') }}" class="company-button">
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


@endsection
