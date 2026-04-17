<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Customer $customer): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'billing', 'sales']);
    }

    public function updateStage1(User $user, Customer $customer): bool
    {
        return in_array($user->role, ['admin', 'billing', 'sales']);
    }

    public function updateStage2(User $user, Customer $customer): bool
    {
        return in_array($user->role, ['admin', 'billing']);
    }

    public function updateStage3(User $user, Customer $customer): bool
    {
        return in_array($user->role, ['admin', 'billing', 'project']);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->role === 'admin';
    }
}
