<?php

namespace App\Services;

use App\Models\BacklogItem;
use App\Models\ItemBlock;
use App\Models\User;

/**
 * Business rules for blocking and unblocking backlog items.
 *
 * A blocked card shows a reason + owner and days blocked.
 */
class ItemBlockingService
{
    /**
     * Block an item with a reason and owner.
     */
    public function block(BacklogItem $item, string $reason, User $owner): void
    {
        // Remove any existing active block first.
        $item->blocks()->whereNull('unblocked_at')->update(['unblocked_at' => now()]);

        ItemBlock::create([
            'backlog_item_id' => $item->id,
            'reason' => $reason,
            'owner_id' => $owner->id,
            'blocked_at' => now(),
        ]);
    }

    /**
     * Unblock an item (close the active block).
     */
    public function unblock(BacklogItem $item): void
    {
        $item->blocks()->whereNull('unblocked_at')->update(['unblocked_at' => now()]);
    }

    /**
     * Return the active block for an item, or null.
     */
    public function activeBlock(BacklogItem $item): ?ItemBlock
    {
        return $item->blocks()->whereNull('unblocked_at')->first();
    }
}
