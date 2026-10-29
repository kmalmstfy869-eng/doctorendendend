@foreach ($queuePatients as $booking)
                                <div class="clinic-surface-card mb-3 border border-border p-4 last:mb-0">

                                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                                        <div class="flex min-w-0 items-center gap-3">

                                            <div class="bq-queue-num">
                                                {{ $loop->iteration }}
                                            </div>

                                            <div class="bq-queue-info">

                                                <div class="bq-queue-title">
                                                    @if ($isClinicSystem && $booking->patient_id)
                                                        <a href="{{ route('clinic.patients.show', $booking->patient_id) }}"
                                                            class="text-xl font-semibold text-primary hover:underline">

                                                            {{ $booking->patient_name }}

                                                        </a>
                                                    @else
                                                        <p class="text-xl font-semibold">
                                                            {{ $booking->patient_name }}
                                                        </p>
                                                    @endif
                                                    <span
                                                        class="badge {{ $booking->booking_type === 'online' ? 'badge-primary' : 'badge-purple' }}">
                                                        {{ $booking->booking_type === 'online' ? 'أونلاين' : 'من العيادة' }}
                                                    </span>

                                                    @if ($booking->booking_type === 'online' && $booking->arrival_status)
                                                        <span class="badge badge-success">
                                                            {{ $booking->arrival_status }}
                                                        </span>
                                                    @endif

                                                </div>

                                                <div class="bq-queue-meta">

                                                    <span class="bq-queue-meta-item bq-queue-service">
                                                        <i data-lucide="clipboard-list"></i>
                                                        <span>{{ $booking->service ?? 'لم تحدد' }}</span>
                                                    </span>

                                                    @if ($booking->start_time)
                                                        <span class="bq-queue-meta-item">
                                                            <i data-lucide="clock-3"></i>
                                                            <span>
                                                                موعد:
                                                                {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}
                                                            </span>
                                                        </span>
                                                    @endif

                                                    @if ($booking->arrived_at)
                                                        <span class="bq-queue-meta-item">
                                                            <i data-lucide="log-in"></i>
                                                            <span>
                                                                وصول:
                                                                {{ $booking->arrived_at->format('h:i A') }}
                                                            </span>
                                                        </span>
                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                        <div class="bq-queue-actions">

                                            @if ($isClinicSystem && $booking->patient_id)
                                                <a href="{{ route('clinic.patients.show', $booking->patient_id) }}"
                                                    class="btn btn-outline btn-sm">

                                                    <i data-lucide="folder-open" class="h-4 w-4"></i>

                                                    ملف المريض

                                                </a>
                                            @endif

                                            <!--<form method="POST" action="{{ route('clinic.bookings.call', $booking) }}">-->

                                            <!--    @csrf-->

                                            <!--    <button type="submit" class="btn btn-outline btn-sm">-->

                                            <!--        <i data-lucide="megaphone" class="h-4 w-4"></i>-->

                                            <!--        استدعاء-->

                                            <!--    </button>-->

                                            <!--</form>-->

                                            <form method="POST" action="{{ route('clinic.bookings.start', $booking) }}">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-default btn-sm">

                                                    <i data-lucide="stethoscope" class="h-4 w-4"></i>

                                                    بدء الكشف

                                                </button>

                                            </form>

                                            <button type="button" class="btn btn-destructive" aria-label="حذف الحجز"
                                                data-cancel-booking="{{ $booking->id }}"
                                                data-cancel-name="{{ $booking->patient_name }}">

                                                <i data-lucide="trash-2" class="size-4">
                                                </i>

                                            </button>

                                        </div>

                                    </div>

                                </div>
                            @endforeach
