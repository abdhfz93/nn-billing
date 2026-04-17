<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'billing', 'sales', 'support']);
    }

    public function view(User $user, Contract $contract): bool
    {
        return in_array($user->role, ['admin', 'billing', 'sales', 'support']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'billing']);
    }

    public function update(User $user, Contract $contract): bool
    {
        return in_array($user->role, ['admin', 'billing']);
    }

    public function delete(User $user, Contract $contract): bool
    {
        return $user->role === 'admin';
    }
}
