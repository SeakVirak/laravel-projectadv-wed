<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;

/**
 * Business rules for which projects a user may see.
 *
 * Developers and QA see only projects they belong to.
 * PM/Admin see all projects.
 */
class ProjectMembershipService
{
    /**
     * Return a query/buildable of the projects visible to the given user.
     */
    public function visibleProjects(User $user)
    {
        if ($user->seesAllProjects()) {
            return Project::query(); // PM/Admin: all projects
        }

        return $user->projects(); // Developer/QA: only their projects
    }
}
