<?php

namespace App\Services;

use App\Enums\SprintState;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Business rules for sprints.
 *
 * - Only one active sprint per project.
 * - Sprint dates must not overlap.
 * - On start: checklist (points vs capacity, items without assignee, goal set);
 *   if points exceed capacity, a note is required.
 * - On complete: unfinished items go to next sprint or backlog.
 * - Completed sprints are read-only.
 * - Deleting a planned sprint sends its items back to the top of the backlog.
 */
class SprintService
{
    /**
     * Create a sprint for the project.
     */
    public function create(User $user, Project $project, array $data): Sprint
    {
        if (! $user->canCreateProjects()) {
            throw new AuthorizationException('Only a Project Manager or Admin can create sprints.');
        }

        $this->validateNoOverlap($project, $data['start_date'], $data['end_date']);
        $this->ensureNoActiveSprint($project); // only relevant if activating, but keep simple

        return Sprint::create(array_merge($data, [
            'project_id' => $project->id,
            'state' => SprintState::Planned->value,
            'created_by' => $user->id,
        ]));
    }

    /**
     * Start a sprint. Returns the start checklist.
     *
     * Checklist: points vs capacity, items without assignee, goal set.
     * If points exceed capacity, capacity_note is required.
     */
    public function start(User $user, Sprint $sprint, array $data): array
    {
        if (! $user->canCreateProjects()) {
            throw new AuthorizationException('Only a Project Manager or Admin can start sprints.');
        }

        if (! $sprint->isPlanned()) {
            throw new \InvalidArgumentException('Only a planned sprint can be started.');
        }

        // Validate capacity note if points exceed capacity.
        $totalPoints = $sprint->totalPoints();
        $capacity = (int) ($data['capacity'] ?? 0);
        if ($totalPoints > $capacity && empty($data['capacity_note'])) {
            throw ValidationException::withMessages([
                'capacity_note' => 'A capacity note is required when points exceed capacity.',
            ]);
        }

        // Ensure no other active sprint on this project.
        $active = $sprint->project->activeSprint();
        if ($active && $active->id !== $sprint->id) {
            throw new \InvalidArgumentException('This project already has an active sprint.');
        }

        DB::transaction(function () use ($sprint, $data, $capacity) {
            $sprint->update([
                'state' => SprintState::Active->value,
                'goal' => $data['goal'] ?? $sprint->goal,
                'capacity' => $capacity,
                'capacity_note' => $data['capacity_note'] ?? null,
            ]);
        });

        return $this->startChecklist($sprint);
    }

    /**
     * Return the start checklist for a sprint.
     */
    public function startChecklist(Sprint $sprint): array
    {
        $totalPoints = $sprint->totalPoints();
        $capacity = $sprint->capacity ?? 0;
        $unassigned = $sprint->unassignedItems()->count();
        $goalSet = ! empty($sprint->goal);

        return [
            'total_points' => $totalPoints,
            'capacity' => $capacity,
            'points_over_capacity' => $totalPoints > $capacity,
            'unassigned_count' => $unassigned,
            'goal_set' => $goalSet,
            'can_start' => true,
        ];
    }

    /**
     * Complete a sprint. Unfinished items are reassigned to the next sprint or backlog.
     */
    public function complete(User $user, Sprint $sprint, array $data): void
    {
        if (! $user->canCreateProjects()) {
            throw new AuthorizationException('Only a Project Manager or Admin can complete sprints.');
        }

        if (! $sprint->isActive()) {
            throw new \InvalidArgumentException('Only an active sprint can be completed.');
        }

        DB::transaction(function () use ($sprint, $data) {
            $finishedItems = $sprint->items()->where('status', 'done')->get();
            $unfinishedItems = $sprint->items()->where('status', '!=', 'done')->get();

            $nextSprintId = $data['next_sprint_id'] ?? null;

            foreach ($unfinishedItems as $item) {
                if ($nextSprintId) {
                    $item->sprint_id = $nextSprintId;
                    $item->save();
                } else {
                    // Move to backlog: remove from sprint, set to top position.
                    $item->sprint_id = null;
                    $item->position = 1;
                    $item->save();
                    $this->shiftPositionsDown($item->project_id);
                }
            }

            $sprint->update([
                'state' => SprintState::Completed->value,
                'completed_at' => now(),
            ]);
        });
    }

    /**
     * Delete a planned sprint. Its items go back to the top of the backlog.
     */
    public function delete(User $user, Sprint $sprint): void
    {
        if (! $user->canCreateProjects()) {
            throw new AuthorizationException('Only a Project Manager or Admin can delete sprints.');
        }

        if (! $sprint->isPlanned()) {
            throw new \InvalidArgumentException('Only a planned sprint can be deleted.');
        }

        DB::transaction(function () use ($sprint) {
            // Send items back to top of backlog.
            foreach ($sprint->items as $item) {
                $item->sprint_id = null;
                $item->position = 1;
                $item->save();
                $this->shiftPositionsDown($item->project_id);
            }

            $sprint->delete();
        });
    }

    /**
     * Add a backlog item to a sprint.
     */
    public function addItem(Sprint $sprint, BacklogItem $item): void
    {
        if (! $sprint->isPlanned() && ! $sprint->isActive()) {
            throw new \InvalidArgumentException('Items can only be added to planned or active sprints.');
        }

        if ($item->project_id !== $sprint->project_id) {
            throw new \InvalidArgumentException('Item must belong to the same project as the sprint.');
        }

        $sprint->items()->attach($item->id);
        $item->update(['sprint_id' => $sprint->id]);
    }

    /**
     * Remove a backlog item from a sprint (back to backlog).
     */
    public function removeItem(Sprint $sprint, BacklogItem $item): void
    {
        if ($sprint->isCompleted()) {
            throw new \InvalidArgumentException('Completed sprints are read-only.');
        }

        $sprint->items()->detach($item->id);
        $item->update(['sprint_id' => null, 'position' => 1]);
        $this->shiftPositionsDown($item->project_id);
    }

    /**
     * Validate that sprint dates do not overlap with existing sprints on the project.
     *
     * @param  Sprint|null  $except  Sprint to exclude from the check (its own dates).
     */
    public function validateNoOverlap(Project $project, $startDate, $endDate, ?Sprint $except = null): void
    {
        $query = $project->sprints()
            ->whereNot('state', 'completed') // completed sprints don't block new ones
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate);

        if ($except) {
            $query->where('id', '!=', $except->id);
        }

        if ($query->exists()) {
            throw new \InvalidArgumentException('Sprint dates overlap with an existing sprint.');
        }
    }

    /**
     * Ensure there is no active sprint on the project.
     */
    private function ensureNoActiveSprint(Project $project): void
    {
        if ($project->activeSprint()) {
            throw new \InvalidArgumentException('This project already has an active sprint.');
        }
    }

    /**
     * Shift positions down for items at position >= 2 after an item moves to position 1.
     */
    private function shiftPositionsDown(int $projectId): void
    {
        $items = BacklogItem::where('project_id', $projectId)
            ->whereNull('sprint_id')
            ->where('position', '>', 1)
            ->orderBy('position', 'asc')
            ->get();

        foreach ($items as $index => $item) {
            $item->update(['position' => $index + 2]);
        }
    }
}
