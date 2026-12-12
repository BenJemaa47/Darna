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
        if ($contract->status === 'signed' || $contract->status === 'expired') {
            return false;
        }

        return $user->role === 'admin'
            || ($user->role === 'owner'
                && $contract->status === 'draft'
                && $contract->owner_id === $user->id);
    }

    public function submit(User $user, Contract $contract): bool
    {
        return $contract->status === 'draft'
            && ($user->role === 'admin'
                || ($user->role === 'owner' && $contract->owner_id === $user->id));
    }

    public function approve(User $user, Contract $contract): bool
    {
        return $user->role === 'admin' && $contract->status === 'pending';
    }

    public function reject(User $user, Contract $contract): bool
    {
        return $user->role === 'admin' && $contract->status === 'pending';
    }

    public function sign(User $user, Contract $contract): bool
    {
        if ($contract->status !== 'approved') {
            return false;
        }

        if ($user->role === 'owner' && $contract->owner_id === $user->id) {
            return $contract->owner_signed_at === null;
        }

        if ($user->role === 'client' && $contract->client_id === $user->id) {
            return $contract->client_signed_at === null;
        }

        return false;
    }

    public function cancel(User $user, Contract $contract): bool
    {
        if (in_array($contract->status, ['signed', 'cancelled', 'expired', 'rejected'], true)) {
            return false;
        }

        return $user->role === 'admin'
            || ($user->role === 'owner' && $contract->owner_id === $user->id);
    }

    public function delete(User $user, Contract $contract): bool
    {
        return $contract->status !== 'signed'
            && $contract->status !== 'cancelled'
            && ($user->role === 'admin'
                || ($user->role === 'owner' && $contract->owner_id === $user->id));
    }
}
