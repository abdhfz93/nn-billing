<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class NotifyBillingOfNewCustomer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly Customer $customer) {}

    public function handle(): void
    {
        $billingUsers = User::where('role', 'billing')
            ->where('status', 'active')
            ->get();

        foreach ($billingUsers as $user) {
            // Mail::to($user)->send(new \App\Mail\NewCustomerNotification($this->customer));
            $user->notify(new \App\Notifications\NewCustomerNotification($this->customer));
        }
    }
}
