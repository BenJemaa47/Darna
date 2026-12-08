<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'owner', 'client'], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Contract $contract): bool
    {
        return $user->role === 'admin'
            || $contract->client_id === $user->id
            || $contract->property?->owner_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'owner'], true);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Contract $contract): bool
    {
        return $user->role === 'admin'
            || $contract->property?->owner_id === $user->id;
    }

    /**
     * Determine whether the user can complete the contract.
     */
    public function complete(User $user, Contract $contract): bool
    {
        return $contract->status === 'active' && $this->update($user, $contract);
    }

    /**
     * Determine whether the user can cancel the contract.
     */
    public function cancel(User $user, Contract $contract): bool
    {
        return $contract->status !== 'cancelled' && $this->update($user, $contract);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Contract $contract): bool
    {
        return $user->role === 'admin';
    }
}
