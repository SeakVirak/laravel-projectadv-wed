<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'To do',
            self::InProgress => 'In progress',
            self::Review => 'Review',
            self::Done => 'Done',
        };
    }

    public function boardColumn(): string
    {
        return match ($this) {
            self::Todo => 'todo',
            self::InProgress => 'in_progress',
            self::Review => 'review',
            self::Done => 'done',
        };
    }
}
