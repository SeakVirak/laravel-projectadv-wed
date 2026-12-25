<?php

namespace App\Models;

use App\Enums\UserRole;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * The projects this user belongs to.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    /**
     * Determine whether the user can create projects and sprints.
     */
    public function canCreateProjects(): bool
    {
        return $this->role?->canCreateProjects() ?? false;
    }

    /**
     * Determine whether the user sees all projects (not only those they belong to).
     */
    public function seesAllProjects(): bool
    {
        return $this->role?->seesAllProjects() ?? false;
    }
}
