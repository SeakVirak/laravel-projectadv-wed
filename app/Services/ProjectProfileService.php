<?php

namespace App\Services;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Business rules for suggesting and changing a project's profile.
 *
 * Profile suggestion:
 *   external customer or contract or criticality high  -> Formal
 *   else team <= 3 and duration <= 6 weeks             -> Lite
 *   else                                               -> Standard
 */
class ProjectProfileService
{
    /**
     * Suggest a profile for the given project inputs.
     */
    public function suggest(array $inputs): ProjectProfile
    {
        $externalCustomer = (bool) ($inputs['external_customer'] ?? false);
        $contract = (bool) ($inputs['contract'] ?? false);
        $criticality = $inputs['criticality'] ?? ProjectCriticality::Low;
        if ($criticality instanceof ProjectCriticality === false) {
            $criticality = ProjectCriticality::from($criticality);
        }

        if ($externalCustomer || $contract || $criticality === ProjectCriticality::High) {
            return ProjectProfile::Formal;
        }

        $teamSize = (int) ($inputs['team_size'] ?? 0);
        $durationWeeks = (int) ($inputs['duration_weeks'] ?? 0);

        if ($teamSize <= 3 && $durationWeeks <= 6) {
            return ProjectProfile::Lite;
        }

        return ProjectProfile::Standard;
    }

    /**
     * Activate a draft project. Only PM/Admin may activate.
     */
    public function activate(User $user, Project $project): void
    {
        if (! $user->canCreateProjects()) {
            throw new AuthorizationException(
                'Only a Project Manager or Admin can activate a project.'
            );
        }

        if (! $project->exists) {
            throw new \InvalidArgumentException('Project does not exist.');
        }

        $project->update(['status' => ProjectStatus::Active->value]);
    }
}
