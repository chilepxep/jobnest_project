<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;

class VerifyEmailQueued extends VerifyEmailBase implements ShouldQueue
{
   use Queueable;

    // Tùy chỉnh số lần thử lại nếu server mail bị lỗi mạng
    public $tries = 3;

public function toMail($notifiable)
{
    $verificationUrl = $this->verificationUrl($notifiable);

    if (strtolower(trim((string) $notifiable->role)) === 'candidate') {
        return (new MailMessage)
            ->subject('Xác thực tài khoản Ứng viên - ' . config('jobnest.brand_name', 'JobNest'))
            ->view('emails.auth.verify-candidate', [
                'verifyUrl'     => $verificationUrl,
                'candidateName' => $notifiable->candidate?->ho_ten ?? 'Bạn',
            ]);
    }

    return (new MailMessage)
        ->subject('Xác thực tài khoản Nhà tuyển dụng - ' . config('jobnest.brand_name', 'JobNest'))
        ->view('emails.auth.verify-employer', [
            'verifyUrl'    => $verificationUrl,
            'employerName' => $notifiable->employer?->ho_ten ?? 'Nhà tuyển dụng',
        ]);
}
}