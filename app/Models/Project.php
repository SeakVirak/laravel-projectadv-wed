<?php

namespace App\Models;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'key', 'name', 'objective', 'team_size', 'duration_weeks',
    'external_customer', 'contract', 'criticality', 'profile', 'status', 'created_by',
])]
#[Hidden([])]
class Project extends Model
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
            'external_customer' => 'boolean',
            'contract' => 'boolean',
            'criticality' => ProjectCriticality::class,
            'profile' => ProjectProfile::class,
            'status' => ProjectStatus::class,
        ];
    }

    /**
     * The users that belong to this project.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * The user who created this project.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The backlog items in this project.
     */
    public function backlogItems(): HasMany
    {
        return $this->hasMany(BacklogItem::class)->orderBy('position', 'asc');
    }

    /**
     * The board columns (with WIP limits) for this project.
     */
    public function boardColumns(): HasMany
    {
        return $this->hasMany(BoardColumn::class)->orderBy('position', 'asc');
    }

    /**
     * Determine whether the project is active (not draft).
     */
    public function isActive(): bool
    {
        return $this->status === ProjectStatus::Active;
    }

    /**
     * Determine whether the project is a Lite project (hides the Sprints page).
     */
    public function isLite(): bool
    {
        return $this->profile === ProjectProfile::Lite;
    }

    /**
     * The sprints of this project.
     */
    public function sprints(): HasMany
    {
        return $this->hasMany(Sprint::class)->orderBy('start_date', 'asc');
    }

    /**
     * The bug reports of this project.
     */
    public function bugReports(): HasMany
    {
        return $this->hasMany(BugReport::class)->orderBy('created_at', 'desc');
    }

    /**
     * The currently active sprint, if any.
     */
    public function activeSprint()
    {
        return $this->sprints()->where('state', 'active')->first();
    }
}
