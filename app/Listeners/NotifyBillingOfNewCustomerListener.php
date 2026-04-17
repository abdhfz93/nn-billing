<?php

namespace App\Listeners;

use App\Events\CustomerCreated;
use App\Jobs\NotifyBillingOfNewCustomer;

class NotifyBillingOfNewCustomerListener
{
    public function handle(CustomerCreated $event): void
    {
        NotifyBillingOfNewCustomer::dispatch($event->customer);
    }
}
