<?php

namespace App\Notifications;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCustomerNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Customer $customer) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New Customer Onboarded: {$this->customer->org_name}")
            ->line("A new customer has completed Stage 1 and is ready for billing setup.")
            ->line("Customer: {$this->customer->org_name}")
            ->line("Customer No: {$this->customer->customer_no}")
            ->action('View Customer', url("/customers/{$this->customer->id}"))
            ->line('Please complete Stage 2 (contract and subscription details).');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message'     => "New customer ready for billing: {$this->customer->org_name}",
            'customer_id' => $this->customer->id,
            'customer_no' => $this->customer->customer_no,
        ];
    }
}
