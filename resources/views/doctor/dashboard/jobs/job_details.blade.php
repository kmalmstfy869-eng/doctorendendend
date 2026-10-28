@extends('doctor.layouts.app')

@section('title', 'تفاصيل الوظيفة | لوحة تحكم الطبيب')

@push('extra_style')
    <link rel="stylesheet" href="@assetv('css/doctor/dashboard/jobs-details.css')">
    <script src="@assetv('js/doctor/job-details.js')" defer></script>
@endpush

@section('content')

<div class="doctor-job-details">




    <div class="details-grid">


        <div class="main-card">


            <div class="job-details-hero">

                <div class="job-details-hero-top">

                    <div class="job-details-title-area">

                        <div class="job-details-icon">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>


                        <div>

                            <span class="job-details-category">

                                {{ $job->category }}

                            </span>


                            <h1 class="job-details-title">

                                {{ $job->title }}

                            </h1>


                            <p class="company-name">

                                {{ $job->company_name }}

                            </p>

                        </div>

                    </div>


                    <button type="button" class="med-share-button" data-view-only
                        aria-label="مشاركة الوظيفة" title="مشاركة الوظيفة">

                        <i class="fa-solid fa-share-nodes"></i>

                    </button>

                </div>

            </div>


            <div class="job-details-data">


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            مكان العمل
                        </span>

                        <strong>
                            {{ $job->location ?: 'لم يتم التحديد' }}
                        </strong>

                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-clock"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            نوع الدوام
                        </span>

                        <strong>
                            {{ $job->job_type ?: 'غير محدد' }}
                        </strong>

                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-money-bill-wave"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            الراتب
                        </span>

                        <strong>

                            @if ($job->salary_min && $job->salary_max)
                                {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }} جنيه
                            @elseif ($job->salary_min)
                                من {{ number_format($job->salary_min) }} جنيه
                            @elseif ($job->salary_max)
                                حتى {{ number_format($job->salary_max) }} جنيه
                            @else
                                غير محدد
                            @endif

                        </strong>

                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            تاريخ النشر
                        </span>

                        <strong>

                            {{ $job->created_at?->translatedFormat('d F Y') ?? 'غير محدد' }}

                        </strong>

                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-briefcase"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            الخبرة
                        </span>

                        <strong>
                            {{ $job->experience ?: 'غير محدد' }}
                        </strong>

                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>


                    <div class="data-text">

                        <span>
                            المؤهل
                        </span>

                        <strong>
                            {{ $job->qualification ?: 'غير محدد' }}
                        </strong>

                    </div>

                </div>


            </div>


            <div class="details-content">


                <section class="content-section">

                    <h2 class="section-title">

                        <i class="fa-solid fa-file-lines"></i>

                        وصف الوظيفة

                    </h2>


                    <p class="med-about-text">
                        {!! nl2br(e($job->description)) !!}
                    </p>

                </section>


                <section class="content-section">

                    <h2 class="section-title">

                        <i class="fa-solid fa-circle-info"></i>

                        معلومات إضافية

                    </h2>


                    <div class="extra-info">


                        <div class="extra-item">

                            <span>
                                عدد الوظائف المطلوبة
                            </span>

                            <strong>

                                {{ $job->vacancies ?? 1 }}

                                وظيفة

                            </strong>

                        </div>


                        <div class="extra-item">

                            <span>
                                ساعات العمل
                            </span>

                            <strong>

                                {{ $job->working_hours ?: 'غير محدد' }}

                            </strong>

                        </div>


                        <div class="extra-item">

                            <span>
                                أيام العمل
                            </span>

                            <strong>

                                {{ $job->working_days ?: 'غير محدد' }}

                            </strong>

                        </div>


                        <div class="extra-item">

                            <span>
                                آخر موعد للتقديم
                            </span>

                            <strong>

                                @if ($job->application_deadline)
                                    {{ $job->application_deadline->translatedFormat('d F Y') }}
                                @else
                                    غير محدد
                                @endif

                            </strong>

                        </div>


                    </div>

                </section>


            </div>

        </div>


        <aside class="job-info-sidebar">


            <div class="apply-card">

                <h3>
                    مهتم بالوظيفة؟
                </h3>


                <p>

                    تواصل مع صاحب الوظيفة مباشرة لمعرفة تفاصيل التقديم.

                </p>


                <button type="button" class="apply-btn" data-view-only>

                    <i class="fa-brands fa-whatsapp"></i>

                    تواصل للتقديم

                </button>


                <button type="button" class="contact-btn" data-view-only>

                    <i class="fa-solid fa-phone"></i>

                    اتصل بصاحب الوظيفة

                </button>

            </div>


            <div class="publisher-card">

                <h3 class="publisher-title">

                    تم نشر الوظيفة بواسطة

                </h3>


                <div class="publisher-info">

                    <div class="company-logo">

                        <i class="fa-solid fa-building"></i>

                    </div>


                    <div>

                        <h4>

                            {{ $job->company_name }}

                        </h4>


                        <p>

                            عضو منذ

                            {{ $job->user?->created_at?->format('Y') ?? 'غير محدد' }}

                        </p>

                    </div>

                </div>

            </div>


            <div class="security-note">

                <div>

                    <i class="fa-solid fa-shield-halved"></i>

                    <strong>
                        تنبيه مهم
                    </strong>

                </div>


                <p>

                    لا تدفع أي أموال مقابل التقديم على الوظيفة،
                    وتأكد من بيانات صاحب العمل قبل إرسال أي معلومات شخصية.

                </p>

            </div>


        </aside>


    </div>

</div>

@endsection
