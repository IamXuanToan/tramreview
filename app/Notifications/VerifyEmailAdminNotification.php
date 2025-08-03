<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use URL;

class VerifyEmailAdminNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $verifyUrl = URL::temporarySignedRoute(
            'admin.verification.verify',  // Tên route xác minh email
            now()->addMinutes(60),  // Liên kết hết hạn sau 60 phút
            ['id' => $notifiable->getKey(), 'hash' => sha1($notifiable->email)] // ID và token (hash)
        );

        return (new MailMessage)
            ->subject('Trạm Review - Xác Minh Email')
            ->view('emails.verify-email', ['user' => $notifiable, 'verifyUrl' => $verifyUrl]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
