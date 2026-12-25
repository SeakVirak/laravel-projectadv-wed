<?php

namespace App\Models;

use App\Enums\SprintState;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'project_id', 'name', 'goal', 'start_date', 'end_date', 'state',
    'capacity', 'capacity_note', 'created_by', 'completed_at',
])]
class Sprint extends Model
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
            'start_date' => 'date',
            'end_date' => 'date',
            'capacity' => 'integer',
            'state' => SprintState::class,
            'completed_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The backlog items assigned to this sprint.
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(BacklogItem::class, 'sprint_backlog_item')
            ->withPivot('created_at')
            ->orderBy('sprint_backlog_item.created_at', 'asc');
    }

    public function bugReports(): HasMany
    {
        return $this->hasMany(BugReport::class);
    }

    public function isPlanned(): bool
    {
        return $this->state === SprintState::Planned;
    }

    public function isActive(): bool
    {
        return $this->state === SprintState::Active;
    }

    public function isCompleted(): bool
    {
        return $this->state === SprintState::Completed;
    }

    /**
     * Total story points of items assigned to this sprint.
     */
    public function totalPoints(): int
    {
        return $this->items()->sum('story_points');
    }

    /**
     * Items in this sprint without an assignee.
     */
    public function unassignedItems()
    {
        return $this->items()->whereNull('assignee_id');
    }

    /**
     * Determine whether the sprint is read-only (completed).
     */
    public function isReadOnly(): bool
    {
        return $this->isCompleted();
    }
}
