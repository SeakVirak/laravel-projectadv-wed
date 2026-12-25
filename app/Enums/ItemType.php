<?php

namespace App\Enums;

enum ItemType: string
{
    case Epic = 'epic';
    case Story = 'story';
    case Task = 'task';
    case Bug = 'bug';

    public function label(): string
    {
        return match ($this) {
            self::Epic => 'Epic',
            self::Story => 'Story',
            self::Task => 'Task',
            self::Bug => 'Bug',
        };
    }

    public function colorClass(): string
    {
        return match ($this) {
            self::Epic => 'bg-blue-100 text-blue-800',
            self::Story => 'bg-green-100 text-green-800',
            self::Task => 'bg-amber-100 text-amber-800',
            self::Bug => 'bg-red-100 text-red-800',
        };
    }
}
