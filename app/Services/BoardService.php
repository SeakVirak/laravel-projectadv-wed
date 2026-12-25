<?php

namespace App\Services;

use App\Enums\ItemStatus;
use App\Models\BacklogItem;
use App\Models\BoardColumn;
use App\Models\ItemStatusHistory;
use App\Models\User;

/**
 * Business rules for board status transitions.
 *
 * - First move to In progress sets started_at.
 * - Move to Done sets done_at.
 * - Moving out of Done clears done_at and adds 1 to reopened_count.
 * - Every move is saved in the item_status_history table.
 * - WIP limits are checked per column; over-limit columns are highlighted.
 */
class BoardService
{
    /**
     * Move an item to a new status, applying timestamp/history rules.
     */
    public function moveToStatus(BacklogItem $item, ItemStatus $newStatus, User $changedBy): void
    {
        $oldStatus = $item->status;
        $now = now();

        $updates = ['status' => $newStatus->value];

        // First move to In progress sets started_at.
        if ($newStatus === ItemStatus::InProgress && is_null($item->started_at)) {
            $updates['started_at'] = $now;
        }

        // Move to Done sets done_at.
        if ($newStatus === ItemStatus::Done) {
            $updates['done_at'] = $now;
        }

        // Moving out of Done clears done_at and adds 1 to reopened_count.
        if ($oldStatus === ItemStatus::Done && $newStatus !== ItemStatus::Done) {
            $updates['done_at'] = null;
            $updates['reopened_count'] = $item->reopened_count + 1;
        }

        $item->update($updates);

        // Save every move in the history table.
        ItemStatusHistory::create([
            'backlog_item_id' => $item->id,
            'from_status' => $oldStatus->value,
            'to_status' => $newStatus->value,
            'changed_by' => $changedBy->id,
            'changed_at' => $now,
        ]);
    }

    /**
     * Get the WIP status for each board column of a project.
     *
     * Returns a map of column -> ['limit' => int|null, 'count' => int, 'over' => bool].
     */
    public function columnWipStatus(int $projectId): array
    {
        $columns = BoardColumn::where('project_id', $projectId)->get()->keyBy('column');

        $counts = BacklogItem::where('project_id', $projectId)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $result = [];

        foreach (ItemStatus::cases() as $status) {
            $column = $columns->get($status->boardColumn());
            $limit = $column?->wip_limit;
            $count = (int) ($counts->get($status->value) ?? 0);

            $result[$status->boardColumn()] = [
                'label' => $status->label(),
                'limit' => $limit,
                'count' => $count,
                'over' => $column?->isOverLimit($count) ?? false,
            ];
        }

        return $result;
    }

    /**
     * Determine whether moving an item into a column would exceed its WIP limit.
     */
    public function wouldExceedWipLimit(BacklogItem $item, ItemStatus $newStatus): bool
    {
        $column = BoardColumn::where('project_id', $item->project_id)
            ->where('column', $newStatus->boardColumn())
            ->first();

        if (! $column || is_null($column->wip_limit)) {
            return false;
        }

        $currentCount = BacklogItem::where('project_id', $item->project_id)
            ->where('status', $newStatus->value)
            ->where('id', '!=', $item->id)
            ->count();

        return ($currentCount + 1) > $column->wip_limit;
    }
}
