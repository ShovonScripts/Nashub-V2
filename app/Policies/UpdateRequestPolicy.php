<?php

namespace App\Policies;

use App\Models\UpdateRequest;
use App\Models\User;

class UpdateRequestPolicy
{
    public function view(User $user, UpdateRequest $updateRequest): bool
    {
        return $user->id === $updateRequest->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, UpdateRequest $updateRequest): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, UpdateRequest $updateRequest): bool
    {
        return $user->isAdmin();
    }

    public function markInProgress(User $user): bool
    {
        return $user->isAdmin();
    }

    public function markCompleted(User $user): bool
    {
        return $user->isAdmin();
    }

    public function markRejected(User $user): bool
    {
        return $user->isAdmin();
    }
}
