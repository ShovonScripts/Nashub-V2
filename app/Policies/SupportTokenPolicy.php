<?php

namespace App\Policies;

use App\Models\SupportToken;
use App\Models\User;

class SupportTokenPolicy
{
    public function view(User $user, SupportToken $supportToken): bool
    {
        return $user->id === $supportToken->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function reply(User $user, SupportToken $supportToken): bool
    {
        if ($supportToken->status === SupportToken::STATUS_CLOSED) {
            return false;
        }

        return $user->id === $supportToken->user_id || $user->isAdmin();
    }

    public function updateStatus(User $user, SupportToken $supportToken): bool
    {
        return $user->isAdmin() && $supportToken->status !== SupportToken::STATUS_CLOSED;
    }
}
