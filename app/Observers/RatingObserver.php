<?php

namespace App\Observers;

use App\Models\Rating;
use App\Services\NotificationService;
use App\Support\PublicData;

class RatingObserver
{
    public function updated(Rating $rating): void
    {
        PublicData::forgetHomeDoctors();
    }

    public function deleted(Rating $rating): void
    {
        PublicData::forgetHomeDoctors();
    }

    public function created(Rating $rating): void
    {
        PublicData::forgetHomeDoctors();
        $doctor = $rating->doctor;

        if (! $doctor) {
            return;
        }

        app(NotificationService::class)->send(
            $doctor,
            'rating',
            'تقييم جديد',
            'تم إضافة تقييم جديد إلى ملفك الطبي.',
            route('doctor.reviews')
        );
    }
}
