<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visit;

class VisitPolicy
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
    public function view(User $user, Visit $visit): bool
    {
        return $user->role === 'admin'
            || $visit->client_id === $user->id
            || $visit->property?->owner_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'client';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Visit $visit): bool
    {
        return $user->role === 'admin'
            || $visit->client_id === $user->id
            || $visit->property?->owner_id === $user->id;
    }

    /**
     * Determine whether the user can cancel the visit.
     */
    public function cancel(User $user, Visit $visit): bool
    {
        return $visit->client_id === $user->id
            && in_array($visit->status, ['pending', 'accepted'], true);
    }

    /**
     * Determine whether the user can accept the visit.
     */
    public function accept(User $user, Visit $visit): bool
    {
        return $visit->status === 'pending'
            && ($user->role === 'admin' || $visit->property?->owner_id === $user->id);
    }

    /**
     * Determine whether the user can reject the visit.
     */
    public function reject(User $user, Visit $visit): bool
    {
        return $visit->status === 'pending'
            && ($user->role === 'admin' || $visit->property?->owner_id === $user->id);
    }

    /**
     * Determine whether the user can mark the visit as complete.
     */
    public function complete(User $user, Visit $visit): bool
    {
        return $visit->status === 'accepted'
            && ($user->role === 'admin' || $visit->property?->owner_id === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Visit $visit): bool
    {
        return $visit->client_id === $user->id || $user->role === 'admin';
    }
}
