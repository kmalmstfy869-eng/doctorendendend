@extends('admin.layout.app')

@section('title', 'لوحة الإدارة | الوظائف')

@section('page-title', 'الوظائف')

@section('page-description', 'عرض وإدارة الوظائف المنشورة على المنصة')

@push('extra_style')
    <link rel="stylesheet" href="{{ asset('css/admin/jobs.css') }}">
@endpush

@section('content')

    @php
        $isUserView = isset($user) && $user;

        $totalJobsCount = $totalJobsCount ?? $jobs->total();
        $pendingJobsCount = $pendingJobsCount ?? 0;
        $approvedJobsCount = $approvedJobsCount ?? 0;
        $rejectedJobsCount = $rejectedJobsCount ?? 0;
    @endphp

    <div class="users-page">

        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="pg-head">

            <div class="pg-title">

                <div class="pg-title-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <div class="pg-title-text">

                    <small>
                        إدارة الوظائف
                    </small>

                    <h1>
                        @if ($isUserView)
                            وظائف {{ $user->name }}
                        @else
                            جميع الوظائف
                        @endif
                    </h1>

                    <p>
                        @if ($isUserView)
                            جميع الوظائف التي قام المستخدم بنشرها
                        @else
                            جميع الوظائف المنشورة على المنصة
                        @endif
                    </p>

                </div>

            </div>


            @if ($isUserView)
                <a href="{{ route('admin.jobs.index') }}" class="pg-btn">

                    <i class="fa-solid fa-briefcase"></i>

                    عرض جميع الوظائف

                </a>
            @endif

        </div>


        {{-- =====================================================
             STAT CARDS
        ====================================================== --}}

        <div class="pg-stats">

            <div class="pg-stat">

                <div class="pg-stat-icon primary">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <div class="pg-stat-info">
                    <span>إجمالي الوظائف</span>
                    <strong>{{ $totalJobsCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon warning">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="pg-stat-info">
                    <span>قيد المراجعة</span>
                    <strong>{{ $pendingJobsCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="pg-stat-info">
                    <span>المقبولة</span>
                    <strong>{{ $approvedJobsCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>

                <div class="pg-stat-info">
                    <span>المرفوضة</span>
                    <strong>{{ $rejectedJobsCount }}</strong>
                </div>

            </div>

        </div>


        {{-- =====================================================
             JOBS TABLE
        ====================================================== --}}

        <div class="users-card">

            <div class="table-responsive">

                <table class="users-table">

                    <thead>

                        <tr>

                            <th>

                            </th>

                            <th>
                                الوظيفة
                            </th>

                            @unless ($isUserView)
                                <th>
                                    بواسطة
                                </th>
                            @endunless

                            <th>
                                الشركة
                            </th>

                            <th>
                                التصنيف
                            </th>

                            <th>
                                نوع العمل
                            </th>

                            <th>
                                المكان
                            </th>

                            <th>
                                الحالة
                            </th>

                            <th>
                                تاريخ النشر
                            </th>

                            <th>
                                الإجراءات
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($jobs as $job)
                            <tr>

                                <td>
                                 🧡   {{ $jobs->firstItem() + $loop->index }}
                                </td>


                                <td>

                                    <div class="user-info">

                                        <div class="user-avatar">

                                            <i class="fa-solid fa-briefcase"></i>

                                        </div>

                                        <div class="user-data">

                                            <strong>
                                                {{ $job->title }}
                                            </strong>

                                        </div>

                                    </div>

                                </td>


                                @unless ($isUserView)
                                    <td>

                                        {{ $job->user->name ?? 'مستخدم غير معروف' }}

                                    </td>
                                @endunless


                                <td>
                                    {{ $job->company_name }}
                                </td>


                                <td>
                                    {{ $job->category }}
                                </td>


                                <td>
                                    {{ $job->job_type }}
                                </td>


                                <td>
                                    {{ $job->location ?? 'غير محدد' }}
                                </td>


                                <td>

                                    @if ($job->status === 'pending')
                                        <span class="status-badge pending">

                                            <i class="fa-solid fa-clock"></i>

                                            قيد المراجعة

                                        </span>
                                    @elseif ($job->status === 'approved')
                                        <span class="status-badge has-jobs">

                                            <i class="fa-solid fa-circle-check"></i>

                                            مقبولة

                                        </span>
                                    @else
                                        <span class="status-badge rejected">

                                            <i class="fa-solid fa-circle-xmark"></i>

                                            مرفوضة

                                        </span>
                                    @endif

                                </td>


                                <td>

                                    {{ $job->created_at?->format('Y-m-d') }}

                                </td>


                                <td>

                                    <div class="user-actions">


                                        <a href="{{ route('admin.jobs.show', $job->id) }}" class="action-btn"
                                            title="عرض الوظيفة">

                                            <i class="fa-solid fa-eye"></i>

                                        </a>


                                        @if ($job->status !== 'approved')
                                            <form method="POST" action="{{ route('admin.jobs.approve', $job->id) }}"
                                                style="display:inline;">

                                                @csrf

                                                @method('PATCH')

                                                <button type="submit" class="action-btn" title="قبول الوظيفة">

                                                    <i class="fa-solid fa-check"></i>

                                                </button>

                                            </form>
                                        @endif


                                        @if ($job->status !== 'rejected')
                                            <form method="POST" action="{{ route('admin.jobs.reject', $job->id) }}"
                                                style="display:inline;">

                                                @csrf

                                                @method('PATCH')

                                                <button type="submit" class="action-btn" title="رفض الوظيفة">

                                                    <i class="fa-solid fa-xmark"></i>

                                                </button>

                                            </form>
                                        @endif


                                        <form method="POST" action="{{ route('admin.jobs.destroy', $job->id) }}"
                                            style="display:inline;"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الوظيفة؟');">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn" title="حذف الوظيفة">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>


                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ $isUserView ? 9 : 10 }}">

                                    <x-home.banner.no_results logo="fa-solid fa-briefcase" title="لا توجد وظائف"
                                        content="لم يتم العثور على أي وظائف منشورة." />

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{ $jobs->withQueryString()->links('vendor.pagination.custom') }}


        </div>

    </div>

@endsection
