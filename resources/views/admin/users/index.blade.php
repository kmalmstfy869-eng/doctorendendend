@extends('admin.layout.app')

@section('title', 'لوحة الإدارة | المستخدمون')

@section('page-title', 'المستخدمون')

@section('page-description', 'عرض وإدارة المستخدمين ومعرفة الوظائف التي قاموا بنشرها')
@push('extra_style')
    <link rel="stylesheet" href="{{ asset('css/admin/jobs.css') }}">
@endpush
@section('content')




    <div class="users-page">

        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="pg-head">

            <div class="pg-title">

                <div class="pg-title-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="pg-title-text">

                    <small>
                        إدارة المستخدمين
                    </small>

                    <h1>
                        المستخدمون
                    </h1>

                    <p>
                        جميع المستخدمين المسجلين على المنصة
                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             STAT CARDS
        ====================================================== --}}

        <div class="pg-stats">

            <div class="pg-stat">

                <div class="pg-stat-icon primary">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="pg-stat-info">
                    <span>إجمالي المستخدمين</span>
                    <strong>{{ $totalUsersCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="pg-stat-info">
                    <span>بريد موثّق</span>
                    <strong>{{ $verifiedUsersCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon warning">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="pg-stat-info">
                    <span>بريد غير موثّق</span>
                    <strong>{{ $unverifiedUsersCount }}</strong>
                </div>

            </div>


            <div class="pg-stat">

                <div class="pg-stat-icon primary">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <div class="pg-stat-info">
                    <span>ناشرو الوظائف</span>
                    <strong>{{ $publishersCount }}</strong>
                </div>

            </div>

        </div>


        {{-- =====================================================
             USERS TABLE
        ====================================================== --}}

        <div class="users-card">

            <div class="table-responsive">

                <table class="users-table">

                    <thead>

                        <tr>

                            <th>

                            </th>

                            <th>
                                المستخدم
                            </th>

                            <th>
                                البريد الإلكتروني
                            </th>

                            <th>
                                توثيق البريد
                            </th>

                            <th>
                                رقم الهاتف
                            </th>

                            <th>
                                الوظائف
                            </th>

                            <th>
                                عدد الوظائف
                            </th>

                            <th>
                                تاريخ التسجيل
                            </th>

                            <th>
                                الإجراءات
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($users as $user)
                            <tr>

                                {{-- ID --}}

                                <td>
                                   🧡 {{ $users->firstItem() + $loop->index }}
                                </td>


                                {{-- USER --}}

                                <td>

                                    <div class="user-info">

                                        <div class="user-avatar">

                                            <i class="fa-solid fa-user"></i>

                                        </div>

                                        <div class="user-data">

                                            <strong>
                                                {{ $user->name }}
                                            </strong>

                                        </div>

                                    </div>

                                </td>


                                {{-- EMAIL --}}

                                <td>

                                    {{ $user->email }}

                                </td>


                                {{-- EMAIL VERIFIED --}}

                                <td>

                                    @if ($user->email_verified_at)
                                        <span class="status-badge has-jobs"
                                            title="تم التوثيق في {{ $user->email_verified_at->format('Y-m-d H:i') }}">

                                            <i class="fa-solid fa-circle-check"></i>

                                            موثّق

                                        </span>
                                    @else
                                        <span class="status-badge pending" title="لم يتم توثيق البريد بعد">

                                            <i class="fa-solid fa-clock"></i>

                                            غير موثّق

                                        </span>
                                    @endif

                                </td>


                                {{-- PHONE --}}

                                <td>

                                    {{ $user->phone ?? 'غير مسجل' }}

                                </td>


                                {{-- HAS JOBS --}}

                                <td>

                                    @if ($user->jobs->count() > 0)
                                        <span class="status-badge has-jobs">

                                            <i class="fa-solid fa-briefcase"></i>

                                            نشر وظائف

                                        </span>
                                    @else
                                        <span class="status-badge no-jobs">

                                            <i class="fa-solid fa-minus"></i>

                                            لم ينشر

                                        </span>
                                    @endif

                                </td>


                                {{-- JOBS COUNT --}}

                                <td>

                                    <span class="jobs-count">

                                        {{ $user->jobs->count() }}

                                    </span>

                                </td>


                                {{-- CREATED AT --}}

                                <td>

                                    {{ $user->created_at?->format('Y-m-d') }}

                                </td>


                                {{-- ACTIONS --}}

                                <td>

                                    <div class="user-actions">

                                        @if ($user->jobs->count() > 0)
                                            <a href="{{ route('admin.user.jobs', $user->id) }}" class="action-btn"
                                                title="عرض الوظائف">

                                                <i class="fa-solid fa-briefcase"></i>

                                            </a>
                                        @else
                                            <span class="action-disabled">

                                                <i class="fa-solid fa-briefcase"></i>

                                            </span>
                                        @endif


                                        {{-- DELETE USER --}}

                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn" title="حذف المستخدم">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9">

                                    <x-home.banner.no_results logo="fa-solid fa-users" title="لا يوجد مستخدمون"
                                        content="لم يتم العثور على أي مستخدمين." />

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{ $users->withQueryString()->links('vendor.pagination.custom') }}


        </div>

    </div>

@endsection
