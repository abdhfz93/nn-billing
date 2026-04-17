<?php

namespace App\Providers;

use App\Events\CustomerCreated;
use App\Listeners\NotifyBillingOfNewCustomerListener;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\User;
use App\Policies\ContractPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Contract::class, ContractPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Event::listen(CustomerCreated::class, NotifyBillingOfNewCustomerListener::class);
    }
}
