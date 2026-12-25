<?php

namespace App\Enums;

enum BugWhereFound: string
{
    case Staging = 'staging';
    case UserTesting = 'user_testing';
    case Production = 'production';

    public function label(): string
    {
        return match ($this) {
            self::Staging => 'Staging',
            self::UserTesting => 'User testing',
            self::Production => 'Production',
        };
    }
}
