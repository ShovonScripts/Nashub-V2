<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return $user->id === $application->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return !$user->applications()
            ->whereIn('status', Application::$activeStatuses)
            ->exists();
    }

    public function update(User $user, Application $application): bool
    {
        return $user->id === $application->user_id || $user->isAdmin();
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->id === $application->user_id
            && $application->status === Application::STATUS_SUBMITTED;
    }

    public function review(User $user): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user): bool
    {
        return $user->isAdmin();
    }

    public function reject(User $user): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user): bool
    {
        return $user->isAdmin();
    }

    public function requestRevision(User $user): bool
    {
        return $user->isAdmin();
    }
}
