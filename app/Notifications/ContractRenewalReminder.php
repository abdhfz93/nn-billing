<?php

namespace App\Notifications;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContractRenewalReminder extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Contract $contract,
        public readonly int $daysUntilExpiry,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Contract Expiring in {$this->daysUntilExpiry} Days: {$this->contract->contract_no}")
            ->line("Contract {$this->contract->contract_no} for {$this->contract->customer->org_name} expires in {$this->daysUntilExpiry} days.")
            ->action('View Contract', url("/contracts/{$this->contract->id}"));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message'     => "Contract {$this->contract->contract_no} expires in {$this->daysUntilExpiry} days",
            'contract_id' => $this->contract->id,
        ];
    }
}
