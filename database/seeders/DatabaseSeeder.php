<?php

namespace Database\Seeders;

use App\Enums\BugSeverity;
use App\Enums\BugWhereFound;
use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use App\Enums\ItemType;
use App\Enums\SprintState;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\BoardColumn;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Creates one user per role, sample projects with board columns (WIP limits),
     * and backlog items so `php artisan migrate:fresh --seed` gives a ready demo.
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

        $this->createDemoProject('TMP', 'Temporary Tracking', 'Track temporary work items.', 4, 8, false, false, 'low', 'lite', 'draft', $users['pm'], [$users['developer'], $users['qa']]);
        $this->createDemoProject('WEB', 'Website Redesign', 'Redesign the company website.', 6, 12, true, false, 'high', 'formal', 'active', $users['admin'], [$users['pm'], $users['developer'], $users['qa']]);
        $this->createDemoProject('API', 'Public API', 'Expose a public REST API.', 3, 5, false, false, 'medium', 'lite', 'draft', $users['pm'], [$users['developer']]);
    }

    /**
     * Create a demo project with board columns and backlog items.
     */
    private function createDemoProject(
        string $key,
        string $name,
        string $objective,
        int $teamSize,
        int $durationWeeks,
        bool $externalCustomer,
        bool $contract,
        string $criticality,
        string $profile,
        string $status,
        User $createdBy,
        array $members
    ): void {
        $project = Project::create([
            'key' => $key,
            'name' => $name,
            'objective' => $objective,
            'team_size' => $teamSize,
            'duration_weeks' => $durationWeeks,
            'external_customer' => $externalCustomer,
            'contract' => $contract,
            'criticality' => $criticality,
            'profile' => $profile,
            'status' => $status,
            'created_by' => $createdBy->id,
        ]);
        $project->users()->attach($members);

        // Board columns with WIP limits.
        $columns = [
            'todo' => ['position' => 1, 'wip_limit' => null],
            'in_progress' => ['position' => 2, 'wip_limit' => 3],
            'review' => ['position' => 3, 'wip_limit' => 2],
            'done' => ['position' => 4, 'wip_limit' => null],
        ];
        foreach ($columns as $column => $cfg) {
            BoardColumn::create([
                'project_id' => $project->id,
                'column' => $column,
                'position' => $cfg['position'],
                'wip_limit' => $cfg['wip_limit'],
            ]);
        }

        // Sample backlog items.
        $epic = BacklogItem::create([
            'project_id' => $project->id,
            'type' => ItemType::Epic->value,
            'key' => $key.'-1',
            'title' => 'Core platform epic',
            'description' => 'Main epic for '.$name,
            'story_points' => 21,
            'priority' => ItemPriority::High->value,
            'status' => ItemStatus::InProgress->value,
            'assignee_id' => $members[0]->id,
            'position' => 1,
            'created_by' => $createdBy->id,
        ]);

        BacklogItem::create([
            'project_id' => $project->id,
            'epic_id' => $epic->id,
            'type' => ItemType::Story->value,
            'key' => $key.'-2',
            'title' => 'User login story',
            'description' => 'As a user, I can log in.',
            'acceptance_criteria' => 'Valid credentials log the user in.',
            'story_points' => 5,
            'priority' => ItemPriority::High->value,
            'status' => ItemStatus::Todo->value,
            'assignee_id' => $members[0]->id,
            'position' => 2,
            'created_by' => $createdBy->id,
        ]);

        BacklogItem::create([
            'project_id' => $project->id,
            'epic_id' => $epic->id,
            'type' => ItemType::Task->value,
            'key' => $key.'-3',
            'title' => 'Set up CI pipeline',
            'description' => 'Configure GitHub Actions.',
            'story_points' => 3,
            'priority' => ItemPriority::Medium->value,
            'status' => ItemStatus::Done->value,
            'assignee_id' => $members[count($members) - 1]->id,
            'position' => 3,
            'created_by' => $createdBy->id,
            'done_at' => now(),
            'started_at' => now()->subDays(2),
        ]);

        BacklogItem::create([
            'project_id' => $project->id,
            'type' => ItemType::Bug->value,
            'key' => $key.'-4',
            'title' => 'Fix login redirect bug',
            'description' => 'Redirect fails after login.',
            'acceptance_criteria' => 'User lands on dashboard after login.',
            'story_points' => 2,
            'priority' => ItemPriority::Critical->value,
            'status' => ItemStatus::Review->value,
            'assignee_id' => $members[0]->id,
            'position' => 4,
            'created_by' => $createdBy->id,
        ]);

        // Sample sprint.
        $start = Carbon::parse('next monday');
        $end = (clone $start)->modify('+2 weeks');
        $sprint = Sprint::create([
            'project_id' => $project->id,
            'name' => 'Sprint 1',
            'goal' => 'Deliver core features.',
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'state' => SprintState::Planned->value,
            'capacity' => 30,
            'capacity_note' => null,
            'created_by' => $createdBy->id,
        ]);

        // Add some items to the sprint.
        $sprint->items()->attach([$epic->id, BacklogItem::where('project_id', $project->id)->where('key', $key.'-2')->first()->id]);

        // Sample bug reports.
        BugReport::create([
            'project_id' => $project->id,
            'title' => 'Login page crashes on Safari',
            'severity' => BugSeverity::S1->value,
            'where_found' => BugWhereFound::Production->value,
            'steps' => 'Open login page on Safari and submit.',
            'expected_result' => 'User is logged in.',
            'actual_result' => 'Page crashes with a JavaScript error.',
            'related_item_id' => BacklogItem::where('project_id', $project->id)->where('key', $key.'-2')->first()->id,
            'status' => 'open',
            'created_by' => $createdBy->id,
        ]);

        BugReport::create([
            'project_id' => $project->id,
            'title' => 'Minor typo on dashboard',
            'severity' => BugSeverity::S4->value,
            'where_found' => BugWhereFound::Staging->value,
            'steps' => 'Navigate to dashboard.',
            'expected_result' => 'No typos.',
            'actual_result' => 'Welcome message has a typo.',
            'related_item_id' => null,
            'status' => 'open',
            'created_by' => $createdBy->id,
        ]);
    }
}
