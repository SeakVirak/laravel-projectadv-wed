<?php

namespace App\Models;

use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use App\Enums\ItemType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'project_id', 'epic_id', 'type', 'key', 'title', 'description', 'acceptance_criteria',
    'story_points', 'priority', 'status', 'assignee_id', 'position', 'sprint_id',
    'started_at', 'done_at', 'reopened_count', 'created_by',
])]
class BacklogItem extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ItemType::class,
            'story_points' => 'integer',
            'priority' => ItemPriority::class,
            'status' => ItemStatus::class,
            'started_at' => 'datetime',
            'done_at' => 'datetime',
            'reopened_count' => 'integer',
        ];
    }

    /**
     * The project this item belongs to.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * The epic this item belongs to (nullable).
     */
    public function epic(): BelongsTo
    {
        return $this->belongsTo(BacklogItem::class, 'epic_id');
    }

    /**
     * The child items of this epic.
     */
    public function children(): HasMany
    {
        return $this->hasMany(BacklogItem::class, 'epic_id');
    }

    /**
     * The user assigned to this item.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * The user who created this item.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The sprint this item is assigned to (nullable).
     */
    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    /**
     * Status change history for this item.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(ItemStatusHistory::class)->orderBy('changed_at', 'desc');
    }

    /**
     * The active block on this item (if any).
     */
    public function activeBlock(): HasOne
    {
        return $this->hasOne(ItemBlock::class)->whereNull('unblocked_at')->orderBy('blocked_at', 'desc');
    }

    /**
     * All blocks on this item.
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(ItemBlock::class);
    }

    /**
     * Determine whether the item is done.
     */
    public function isDone(): bool
    {
        return $this->status === ItemStatus::Done;
    }

    /**
     * Determine whether the item is currently blocked.
     */
    public function isBlocked(): bool
    {
        return $this->activeBlock()->exists();
    }

    /**
     * Calculate the age of the item in its current status in working days (Mon-Fri).
     */
    public function ageInStatusWorkingDays(): int
    {
        $start = match ($this->status) {
            ItemStatus::Todo => $this->created_at,
            ItemStatus::InProgress => $this->started_at ?? $this->created_at,
            ItemStatus::Review => $this->statusHistory()->where('to_status', 'review')->first()?->changed_at ?? $this->created_at,
            ItemStatus::Done => $this->statusHistory()->where('to_status', 'done')->first()?->changed_at ?? $this->created_at,
        };

        if (! $start) {
            return 0;
        }

        return $this->countWorkingDays($start, now());
    }

    /**
     * Calculate the number of days the item has been blocked.
     */
    public function daysBlocked(): int
    {
        $block = $this->activeBlock()->first();

        if (! $block) {
            return 0;
        }

        return $this->countWorkingDays($block->blocked_at, now());
    }

    /**
     * Count working days (Monday-Friday) between two dates, inclusive of start, exclusive of end.
     */
    protected function countWorkingDays(\DateTimeInterface $start, \DateTimeInterface $end): int
    {
        $start = clone $start;
        $end = clone $end;

        // Normalize to start of day.
        $start->setTime(0, 0, 0);
        $end->setTime(0, 0, 0);

        $days = 0;
        while ($start < $end) {
            $dayOfWeek = (int) $start->format('N'); // 1 = Monday, 7 = Sunday
            if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                $days++;
            }
            $start->modify('+1 day');
        }

        return $days;
    }
}
