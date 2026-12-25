<?php

namespace App\Services;

use App\Models\BacklogItem;

/**
 * Business rules for drag-and-drop reordering of backlog items.
 *
 * The order is saved via the `position` column. Items within a project are
 * ordered by position; reordering persists the new positions.
 */
class ItemOrderService
{
    /**
     * Reorder items within a project after a drag-and-drop move.
     *
     * $orderedIds is the list of item IDs in their new order (1-based positions).
     */
    public function reorder(int $projectId, array $orderedIds): void
    {
        foreach ($orderedIds as $position => $itemId) {
            BacklogItem::where('id', $itemId)
                ->where('project_id', $projectId)
                ->update(['position' => $position + 1]);
        }
    }

    /**
     * Return the next position number for a new item in a project.
     */
    public function nextPosition(int $projectId): int
    {
        $max = BacklogItem::where('project_id', $projectId)->max('position');

        return ($max ?? 0) + 1;
    }
}
