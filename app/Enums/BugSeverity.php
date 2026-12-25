<?php

namespace App\Enums;

enum BugSeverity: string
{
    case S1 = 'S1';
    case S2 = 'S2';
    case S3 = 'S3';
    case S4 = 'S4';

    public function label(): string
    {
        return match ($this) {
            self::S1 => 'S1 - Critical',
            self::S2 => 'S2 - High',
            self::S3 => 'S3 - Medium',
            self::S4 => 'S4 - Low',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::S1 => 'badge-severity-s1',
            self::S2 => 'badge-severity-s2',
            self::S3 => 'badge-severity-s3',
            self::S4 => 'badge-severity-s4',
        };
    }

    public function goesToActiveSprint(): bool
    {
        return $this === self::S1;
    }

    public function goesToTopOfBacklog(): bool
    {
        return in_array($this, [self::S3, self::S4], true);
    }

    public function flagsForPmAndPo(): bool
    {
        return $this === self::S2;
    }
}
