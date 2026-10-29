@foreach ($currentExam as $exam)
                                <div class="bq-current-card @if (!$loop->last) mb-4 @endif">

                                    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">

                                        <div class="flex min-w-0 items-center gap-4">

                                            <div
                                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-primary-soft text-primary">

                                                <i data-lucide="user-round" class="h-7 w-7"></i>

                                            </div>

                                            <div class="min-w-0">

                                                <div class="flex flex-wrap items-center gap-2">

                                                    <h3 class="truncate text-lg font-bold text-foreground">
                                                        {{ $exam->patient_name ?? 'مريض بدون اسم' }}
                                                    </h3>

                                                    <span class="badge badge-purple">
                                                        داخل الكشف
                                                    </span>

                                                </div>

                                                <div
                                                    class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted-foreground">

                                                    @if ($exam->service)
                                                        <span class="flex items-center gap-1.5">

                                                            <i data-lucide="stethoscope" class="h-3.5 w-3.5"></i>

                                                            {{ $exam->service }}

                                                        </span>
                                                    @endif

                                                    @if ($exam->started_at)
                                                        <span class="flex items-center gap-1.5">

                                                            <i data-lucide="clock-3" class="h-3.5 w-3.5"></i>

                                                            بدأ {{ $exam->started_at->format('H:i') }}

                                                        </span>
                                                    @endif

                                                    @if ($exam->patient_phone)
                                                        <span class="flex items-center gap-1.5">

                                                            <i data-lucide="phone" class="h-3.5 w-3.5"></i>

                                                            {{ $exam->patient_phone }}

                                                        </span>
                                                    @endif

                                                </div>

                                            </div>

                                        </div>


                                        <div class="flex flex-wrap gap-2">

                                            @if ($exam->patient_id && $isClinicSystem)
                                                <a href="{{ route('clinic.patients.show', $exam->patient_id) }}"
                                                    class="btn btn-outline">

                                                    <i data-lucide="folder-open" class="h-4 w-4"></i>

                                                    ملف المريض

                                                </a>
                                            @endif

                                            <form method="POST" action="{{ route('clinic.bookings.finish', $exam) }}">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-default">

                                                    <i data-lucide="circle-check-big" class="h-4 w-4"></i>

                                                    إنهاء الكشف

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>
                            @endforeach
