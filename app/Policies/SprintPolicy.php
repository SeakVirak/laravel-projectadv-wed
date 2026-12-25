<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\User;

class SprintPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Sprint $sprint): bool
    {
        return $user->seesAllProjects() || $sprint->project->users->contains($user->id);
    }

    public function create(User $user, Project $project): bool
    {
        return $user->canCreateProjects();
    }

    public function update(User $user, Sprint $sprint): bool
    {
        return $user->canCreateProjects() && ! $sprint->isCompleted();
    }

    public function start(User $user, Sprint $sprint): bool
    {
        return $user->canCreateProjects() && $sprint->isPlanned();
    }

    public function complete(User $user, Sprint $sprint): bool
    {
        return $user->canCreateProjects() && $sprint->isActive();
    }

    public function delete(User $user, Sprint $sprint): bool
    {
        return $user->canCreateProjects() && $sprint->isPlanned();
    }
}
