<?php

namespace App\Policies;

use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;

class BugReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, BugReport $bug): bool
    {
        return $user->seesAllProjects() || $bug->project->users->contains($user->id);
    }

    public function create(User $user, Project $project): bool
    {
        return $user->seesAllProjects() || $project->users->contains($user->id);
    }

    public function update(User $user, BugReport $bug): bool
    {
        return $user->canCreateProjects() || $bug->created_by === $user->id;
    }

    public function delete(User $user, BugReport $bug): bool
    {
        return $user->canCreateProjects();
    }
}
