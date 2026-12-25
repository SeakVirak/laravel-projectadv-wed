<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'column', 'wip_limit', 'position'])]
class BoardColumn extends Model
{
    use HasFactory;

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Determine whether the column is over its WIP limit given a count of items.
     */
    public function isOverLimit(int $itemCount): bool
    {
        return $this->wip_limit !== null && $itemCount > $this->wip_limit;
    }
}
