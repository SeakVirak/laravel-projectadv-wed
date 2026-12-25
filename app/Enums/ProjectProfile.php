<?php

namespace App\Enums;

enum ProjectProfile: string
{
    case Formal = 'formal';
    case Lite = 'lite';
    case Standard = 'standard';

    public function label(): string
    {
        return match ($this) {
            self::Formal => 'Formal',
            self::Lite => 'Lite',
            self::Standard => 'Standard',
        };
    }
}
