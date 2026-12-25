<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Creates one user per role and a few sample projects with team memberships
     * so `php artisan migrate:fresh --seed` gives a ready demo.
     */
    public function run(): void
    {
        $users = [];

        foreach ([
            'Admin' => ['admin@example.com', UserRole::Admin],
            'Project Manager' => ['pm@example.com', UserRole::ProjectManager],
            'Product Owner' => ['po@example.com', UserRole::ProductOwner],
            'Developer' => ['developer@example.com', UserRole::Developer],
            'QA' => ['qa@example.com', UserRole::QA],
        ] as $label => [$email, $role]) {
            $users[$role->value] = User::factory()->create([
                'name' => $label,
                'email' => $email,
                'password' => bcrypt('password'),
                'role' => $role->value,
            ]);
        }

        // Sample projects.
        $tmp = Project::create([
            'key' => 'TMP',
            'name' => 'Temporary Tracking',
            'objective' => 'Track temporary work items.',
            'team_size' => 4,
            'duration_weeks' => 8,
            'external_customer' => false,
            'contract' => false,
            'criticality' => 'low',
            'profile' => 'lite',
            'status' => 'draft',
            'created_by' => $users['pm']->id,
        ]);
        $tmp->users()->attach([$users['developer']->id, $users['qa']->id]);

        $web = Project::create([
            'key' => 'WEB',
            'name' => 'Website Redesign',
            'objective' => 'Redesign the company website.',
            'team_size' => 6,
            'duration_weeks' => 12,
            'external_customer' => true,
            'contract' => false,
            'criticality' => 'high',
            'profile' => 'formal',
            'status' => 'active',
            'created_by' => $users['admin']->id,
        ]);
        $web->users()->attach([$users['pm']->id, $users['developer']->id, $users['qa']->id]);

        $api = Project::create([
            'key' => 'API',
            'name' => 'Public API',
            'objective' => 'Expose a public REST API.',
            'team_size' => 3,
            'duration_weeks' => 5,
            'external_customer' => false,
            'contract' => false,
            'criticality' => 'medium',
            'profile' => 'lite',
            'status' => 'draft',
            'created_by' => $users['pm']->id,
        ]);
        $api->users()->attach([$users['developer']->id]);
    }
}
