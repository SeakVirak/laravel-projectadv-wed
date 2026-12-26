<?php

namespace App\Services;

use App\Models\BoardColumn;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;

/**
 * Attention feed: list of warnings.
 *
 * Warnings:
 *   - Item blocked > 3 working days.
 *   - Board column WIP exceeded.
 *   - Open S1 bug.
 */
class AttentionFeedService
{
    /**
     * Return warnings for the given project.
     */
    public function feedForProject(Project $project, User $user): array
    {
        $warnings = [];

        // Blocked > 3 working days.
        $items = $project->backlogItems()->with('activeBlock.owner')->get();
        foreach ($items as $item) {
            if ($item->isBlocked() && $item->daysBlocked() > 3) {
                $warnings[] = [
                    'type' => 'blocked_long',
                    'label' => 'Blocked > 3 working days',
                    'item' => $item,
                    'message' => "{$item->key} — {$item->title} has been blocked for {$item->daysBlocked()} working days.",
                    'severity' => 'high',
                ];
            }
        }

        // WIP exceeded.
        $columns = BoardColumn::where('project_id', $project->id)->get();
        foreach ($columns as $column) {
            $count = $items->where('status', $column->column)->count();
            if ($column->isOverLimit($count)) {
                $warnings[] = [
                    'type' => 'wip_exceeded',
                    'label' => 'WIP exceeded',
                    'item' => null,
                    'message' => "Column {$column->column} is over its WIP limit ({$count}/{$column->wip_limit}).",
                    'severity' => 'medium',
                ];
            }
        }

        // Open S1 bugs.
        $s1Bugs = BugReport::where('project_id', $project->id)
            ->where('severity', 'S1')
            ->where('status', 'open')
            ->get();
        foreach ($s1Bugs as $bug) {
            $warnings[] = [
                'type' => 'open_s1_bug',
                'label' => 'Open S1 bug',
                'item' => $bug,
                'message' => "S1 bug '{$bug->title}' is open and requires immediate attention.",
                'severity' => 'critical',
            ];
        }

        usort($warnings, fn ($a, $b) => $this->severityRank($b) <=> $this->severityRank($a));

        return $warnings;
    }

    /**
     * Return warnings across all projects the user can see.
     */
    public function feedForUser(User $user): array
    {
        $projects = $user->seesAllProjects()
            ? Project::query()
            : $user->projects();

        $warnings = [];
        foreach ($projects->get() as $project) {
            $warnings = array_merge($warnings, $this->feedForProject($project, $user));
        }

        usort($warnings, fn ($a, $b) => $this->severityRank($b) <=> $this->severityRank($a));

        return $warnings;
    }

    private function severityRank(array $warning): int
    {
        return match ($warning['severity']) {
            'critical' => 4,
            'high' => 3,
            'medium' => 2,
            default => 1,
        };
    }
}
