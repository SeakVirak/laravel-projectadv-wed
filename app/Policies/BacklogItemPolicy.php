<?php

namespace App\Policies;

use App\Models\BacklogItem;
use App\Models\User;

class BacklogItemPolicy
{
    /**
     * Determine whether the user can view any backlog items.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the item.
     */
    public function view(User $user, BacklogItem $item): bool
    {
        return $user->seesAllProjects() || $item->project->users->contains($user->id);
    }

    /**
     * Determine whether the user can create backlog items.
     */
    public function create(User $user): bool
    {
        return $user->canCreateProjects();
    }

    /**
     * Determine whether the user can update the item.
     */
    public function update(User $user, BacklogItem $item): bool
    {
        return $user->canCreateProjects();
    }

    /**
     * Determine whether the user can change the item's status (board drag).
     */
    public function updateStatus(User $user, BacklogItem $item): bool
    {
        return $user->canCreateProjects() || $item->project->users->contains($user->id);
    }

    /**
     * Determine whether the user can delete the item.
     */
    public function delete(User $user, BacklogItem $item): bool
    {
        return $user->canCreateProjects();
    }
}
