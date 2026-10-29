<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class DoctorApproved extends Notification
{
    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('تم قبول حسابك في '.config('app.name'))
            ->greeting('مرحباً '.$notifiable->name.'،')
            ->line('يسعدنا إبلاغك بأنه تمت الموافقة على حسابك بنجاح.')
            ->line('يمكنك الآن تسجيل الدخول والاستفادة من خدمات المنصة.')
            ->action('تسجيل الدخول', url('/login'))
            ->line('نشكرك على انضمامك إلينا، ونتمنى لك تجربة مميزة.')
            ->salutation('مع تحياتنا، فريق '.config('app.name'));
    }
}
