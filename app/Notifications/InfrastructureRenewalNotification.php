<?php

namespace App\Notifications;

use App\Models\Client\InfrastructureRenewal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InfrastructureRenewalNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly InfrastructureRenewal $renewal,
        public readonly int $daysRemaining
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $typeLabel = $this->renewal->typeLabel();
        $statusText = $this->daysRemaining < 0
            ? 'expired ' . abs($this->daysRemaining) . ' day(s) ago'
            : ($this->daysRemaining === 0
                ? 'due today'
                : "due in {$this->daysRemaining} day(s)");

        $mail = (new MailMessage)
            ->subject("[Staffee Alert] {$typeLabel}: {$this->renewal->name} ({$statusText})")
            ->greeting("Hello {$notifiable->name},")
            ->line("This is an automated {$typeLabel} reminder for **{$this->renewal->name}**.")
            ->line("Status: **{$statusText}** (Target/Expiry Date: {$this->renewal->expiry_date->format('d M Y')}).");

        if ($this->renewal->provider) {
            $mail->line("Provider: {$this->renewal->provider}");
        }

        if ($this->renewal->client) {
            $mail->line("Client: {$this->renewal->client->name}");
        }

        if ((float) $this->renewal->renewal_cost > 0) {
            $mail->line("Estimated Cost: {$this->renewal->currency} " . number_format((float) $this->renewal->renewal_cost, 2));
        }

        return $mail->action('Review Renewals', route('admin.renewals.index', ['type' => $this->renewal->type]));
    }
}
