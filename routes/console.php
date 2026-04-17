<?php

use App\Jobs\SendContractRenewalReminder;
use App\Models\Contract;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily: check contracts expiring in 30 days and 7 days, dispatch renewal reminders
Schedule::call(function () {
    $today = Carbon::today();

    foreach ([30, 7] as $days) {
        Contract::where('status', 'active')
            ->whereDate('end_date', $today->copy()->addDays($days))
            ->with('customer')
            ->each(fn ($contract) => SendContractRenewalReminder::dispatch($contract, $days));
    }

    // Mark overdue contracts
    Contract::where('status', 'active')
        ->where('end_date', '<', $today)
        ->update(['status' => 'expired']);
})->daily()->name('contract-renewal-reminders');
