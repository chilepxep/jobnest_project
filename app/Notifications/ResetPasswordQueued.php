<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordQueued extends Notification implements ShouldQueue
{
    use Queueable;
public $tries = 3;

    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isEmployer = strtolower(trim((string) $notifiable->role)) === 'employer';
        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        $roleLabel = $isEmployer ? 'Nhà tuyển dụng' : 'Ứng viên';
        $recipientName = $isEmployer
            ? ($notifiable->employer?->ho_ten ?? 'Nhà tuyển dụng')
            : ($notifiable->candidate?->ho_ten ?? 'Bạn');

        $resetUrl = route($isEmployer ? 'employer.password.reset' : 'candidate.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject("Đặt lại mật khẩu {$roleLabel} - " . config('jobnest.brand_name', 'JobNest'))
            ->view('emails.auth.reset-password', [
                'resetUrl'      => $resetUrl,
                'recipientName' => $recipientName,
                'roleLabel'     => $roleLabel,
                'expireMinutes' => $expireMinutes,
            ]);
    }
}