<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    // Seconds to wait before each retry
    public array $backoff = [10, 60];

    public function __construct(
        public string $jobTitle,
        public string $from,
        public string $to,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your application status changed')
            ->line("Your application for {$this->jobTitle} moved from {$this->from} to {$this->to}.")
            ->action('View your dashboard', route('dashboard'));
    }
}
