<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $expire = config(
            'auth.passwords.'.config('auth.defaults.passwords').'.expire',
            60
        );

        return (new MailMessage)
            ->subject('Atur Ulang Password Akunmu')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akunmu.')
            ->action('Atur Ulang Password', $this->resetUrl($notifiable))
            ->line("Tautan ini akan kedaluwarsa dalam {$expire} menit.")
            ->line('Jika kamu tidak meminta reset password, abaikan saja email ini.')
            ->salutation('Salam, '.config('app.name'));
    }
}
