<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContractService
{
    public function create(Customer $customer, array $data): Contract
    {
        return DB::transaction(function () use ($customer, $data) {
            $contract = $customer->contracts()->create([
                'contract_no' => $this->generateContractNo(),
                'type'        => $data['type'] ?? 'new',
                'start_date'  => $data['start_date'],
                'end_date'    => $data['end_date'],
                'renewal_date'=> $this->calcRenewalDate($data['end_date']),
                'status'      => 'draft',
                'notes'       => $data['notes'] ?? null,
                'created_by'  => Auth::id(),
            ]);

            $customer->update(['stage2_status' => 'complete']);

            return $contract;
        });
    }

    public function activate(Contract $contract): Contract
    {
        $contract->update(['status' => 'active']);
        return $contract;
    }

    private function calcRenewalDate(string $endDate): string
    {
        return \Carbon\Carbon::parse($endDate)->subDays(30)->toDateString();
    }

    private function generateContractNo(): string
    {
        $count = Contract::withTrashed()->count();
        return 'CT-' . str_pad($count + 1, 5, '0', STR_PAD_LEFT);
    }
}
