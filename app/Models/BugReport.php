<?php

namespace App\Models;

use App\Enums\BugSeverity;
use App\Enums\BugWhereFound;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'project_id', 'title', 'severity', 'where_found', 'steps',
    'expected_result', 'actual_result', 'related_item_id', 'status',
    'sprint_id', 'created_by',
])]
class BugReport extends Model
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
            'severity' => BugSeverity::class,
            'where_found' => BugWhereFound::class,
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

    public function relatedItem(): BelongsTo
    {
        return $this->belongsTo(BacklogItem::class, 'related_item_id');
    }

    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    public function isS1(): bool
    {
        return $this->severity === BugSeverity::S1;
    }

    public function isS2(): bool
    {
        return $this->severity === BugSeverity::S2;
    }

    public function isS3OrS4(): bool
    {
        return in_array($this->severity, [BugSeverity::S3, BugSeverity::S4], true);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
