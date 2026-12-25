<?php

namespace App\Services;

use App\Enums\BugSeverity;
use App\Models\BacklogItem;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

/**
 * Business rules for bug reports.
 *
 * Routing:
 *   S1  -> add to active sprint, notify PM, PO and the item's developer.
 *   S2  -> flag for PM and PO: plan within 1 working day.
 *   S3/S4 -> top of the backlog, label Needs triage.
 */
class BugReportService
{
    /**
     * Create a bug report and route it based on severity.
     *
     * Returns the created bug report and a notification summary describing who
     * will be notified (shown to the user before saving).
     */
    public function create(User $user, Project $project, array $data): array
    {
        $bug = BugReport::create(array_merge($data, [
            'project_id' => $project->id,
            'status' => 'open',
            'created_by' => $user->id,
        ]));

        $this->routeBug($bug, $user);

        return [
            'bug' => $bug,
            'notification' => $this->notificationSummary($bug, $project, $user),
        ];
    }

    /**
     * Route the bug based on severity.
     */
    private function routeBug(BugReport $bug, User $user): void
    {
        if ($bug->severity === BugSeverity::S1) {
            // S1 -> add to active sprint, notify PM, PO and item's developer.
            $activeSprint = $bug->project->activeSprint();
            if ($activeSprint) {
                $bug->update(['sprint_id' => $activeSprint->id]);
            }
        } elseif ($bug->severity === BugSeverity::S2) {
            // S2 -> flag for PM and PO: plan within 1 working day.
            // No sprint assignment; flagged in attention feed.
        } else {
            // S3/S4 -> top of the backlog, label Needs triage.
            if ($bug->related_item_id) {
                $item = BacklogItem::find($bug->related_item_id);
                if ($item && $item->project_id === $bug->project_id) {
                    $item->update(['position' => 1]);
                    $this->shiftPositionsDown($item->project_id, 1, $item->id);
                }
            }
        }
    }

    /**
     * Build a human-readable summary of who will be notified.
     */
    public function notificationSummary(BugReport $bug, Project $project, User $reporter): array
    {
        $notified = [];

        if ($bug->isS1()) {
            $notified[] = 'Project Manager';
            $notified[] = 'Product Owner';
            if ($bug->related_item_id && $bug->relatedItem) {
                $dev = $bug->relatedItem->assignee;
                if ($dev) {
                    $notified[] = 'Item developer ('.$dev->name.')';
                }
            }
            $notified[] = 'Added to active sprint';
        } elseif ($bug->isS2()) {
            $notified[] = 'Project Manager';
            $notified[] = 'Product Owner';
            $notified[] = 'Plan within 1 working day';
        } else {
            $notified[] = 'Added to top of backlog';
            $notified[] = 'Label: Needs triage';
        }

        return [
            'severity' => $bug->severity->label(),
            'notified' => $notified,
        ];
    }

    /**
     * Shift positions down for backlog items after an item moves to position 1.
     *
     * @param  int  $exceptId  The item moved to position 1 (it must not be shifted).
     */
    private function shiftPositionsDown(int $projectId, int $fromPosition, int $exceptId): void
    {
        $items = BacklogItem::where('project_id', $projectId)
            ->whereNull('sprint_id')
            ->where('id', '!=', $exceptId)
            ->where('position', '>=', $fromPosition)
            ->orderBy('position', 'asc')
            ->get();

        foreach ($items as $item) {
            $item->update(['position' => $item->position + 1]);
        }
    }
}
