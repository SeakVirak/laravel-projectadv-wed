<?php

namespace App\Enums;

enum SprintState: string
{
    case Planned = 'planned';
    case Active = 'active';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Planned',
            self::Active => 'Active',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Planned => 'badge-sprint-planned',
            self::Active => 'badge-sprint-active',
            self::Completed => 'badge-sprint-completed',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }
}
