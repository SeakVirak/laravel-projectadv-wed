<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ProjectManager = 'pm';
    case ProductOwner = 'product_owner';
    case Developer = 'developer';
    case QA = 'qa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::ProjectManager => 'Project Manager',
            self::ProductOwner => 'Product Owner',
            self::Developer => 'Developer',
            self::QA => 'QA',
        };
    }

    public function canCreateProjects(): bool
    {
        return in_array($this, [self::Admin, self::ProjectManager], true);
    }

    public function seesAllProjects(): bool
    {
        return in_array($this, [self::Admin, self::ProjectManager], true);
    }
}
