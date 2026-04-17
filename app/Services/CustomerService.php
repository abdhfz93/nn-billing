<?php

namespace App\Services;

use App\Events\CustomerCreated;
use App\Models\Customer;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function createStage1(array $data): Customer
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create([
                'org_name'       => $data['org_name'],
                'billing_entity' => $data['billing_entity'] ?? null,
                'industry'       => $data['industry'] ?? null,
                'currency'       => $data['currency'] ?? 'SGD',
                'status'         => 'draft',
                'stage1_status'  => 'draft',
                'created_by'     => Auth::id(),
            ]);

            if (!empty($data['contacts'])) {
                foreach ($data['contacts'] as $contact) {
                    $customer->contacts()->create($contact);
                }
            }

            return $customer;
        });
    }

    public function completeStage1(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->update(array_merge($data, ['stage1_status' => 'complete']));

            if ($customer->customer_no === null) {
                $customer->update(['customer_no' => $this->generateCustomerNo()]);
            }

            event(new CustomerCreated($customer));

            return $customer->fresh();
        });
    }

    public function completeStage2(Customer $customer, array $data): Customer
    {
        $customer->update(array_merge($data, ['stage2_status' => 'complete']));
        $this->updateOverallStatus($customer);
        return $customer->fresh();
    }

    public function completeStage3(Customer $customer, array $data): Customer
    {
        $customer->update(array_merge($data, ['stage3_status' => 'complete']));
        $this->updateOverallStatus($customer);
        return $customer->fresh();
    }

    private function updateOverallStatus(Customer $customer): void
    {
        $allComplete = $customer->stage1_status === 'complete'
            && $customer->stage2_status === 'complete'
            && $customer->stage3_status === 'complete';

        if ($allComplete && $customer->status === 'draft') {
            $customer->update(['status' => 'active']);
        }
    }

    private function generateCustomerNo(): string
    {
        $last = Customer::withTrashed()->whereNotNull('customer_no')->count();
        return 'NB-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }
}
