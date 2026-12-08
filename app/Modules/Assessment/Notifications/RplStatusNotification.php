<?php

namespace App\Modules\Assessment\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RplStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $subjectLine,
        private readonly string $bodyLine,
        private readonly ?string $actionUrl = null,
        private readonly string $actionLabel = 'Buka Portal SIERRA RPL'
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->subjectLine)
            ->greeting("Halo {$notifiable->name},")
            ->line($this->bodyLine);

        if ($this->actionUrl) {
            $mail->action($this->actionLabel, $this->actionUrl);
        }

        return $mail->line('Terima kasih telah menggunakan SIERRA RPL Universitas Trunojoyo Madura.');
    }
}
