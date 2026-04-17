<?php

namespace App\Jobs;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendContractRenewalReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly Contract $contract,
        public readonly int $daysUntilExpiry,
    ) {}

    public function handle(): void
    {
        $recipients = User::whereIn('role', ['billing', 'sales'])
            ->where('status', 'active')
            ->get();

        foreach ($recipients as $user) {
            $user->notify(new \App\Notifications\ContractRenewalReminder($this->contract, $this->daysUntilExpiry));
        }
    }
}
