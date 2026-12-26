<?php

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\BoardColumn;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BoardTest extends TestCase
{
    use RefreshDatabase;

    private function roleUser(UserRole $role): User
    {
        return User::factory()->create([
            'email' => strtolower($role->value).'@example.com',
            'password' => bcrypt('password'),
            'role' => $role->value,
        ]);
    }

    private function createProject(array $overrides = [], ?User $createdBy = null): Project
    {
        return Project::factory()->create(array_merge([
            'created_by' => $createdBy ?? $this->roleUser(UserRole::ProjectManager)->id,
        ], $overrides));
    }

    public function test_board_displays_wip_status(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        BoardColumn::create([
            'project_id' => $project->id,
            'column' => 'in_progress',
            'wip_limit' => 2,
            'position' => 2,
        ]);

        $this->actingAs($pm);

        $this->get(route('board.index', $project))->assertOk()->assertSee('In progress')->assertSee('2');
    }

    public function test_first_move_to_in_progress_sets_started_at(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Todo->value,
            'started_at' => null,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::InProgress->value,
        ])->assertRedirect();

        $this->assertNotNull($item->fresh()->started_at);
    }

    public function test_move_to_done_sets_done_at(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::InProgress->value,
            'done_at' => null,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::Done->value,
        ])->assertRedirect();

        $this->assertNotNull($item->fresh()->done_at);
    }

    public function test_moving_out_of_done_clears_done_at_and_increments_reopened(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Done->value,
            'done_at' => now(),
            'reopened_count' => 0,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::Todo->value,
        ])->assertRedirect();

        $fresh = $item->fresh();
        $this->assertNull($fresh->done_at);
        $this->assertSame(1, $fresh->reopened_count);
    }

    public function test_status_history_is_saved_on_every_move(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Todo->value,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::InProgress->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('item_status_history', [
            'backlog_item_id' => $item->id,
            'from_status' => 'todo',
            'to_status' => 'in_progress',
        ]);
    }

    public function test_wip_limit_prevents_move(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        BoardColumn::create([
            'project_id' => $project->id,
            'column' => 'in_progress',
            'wip_limit' => 1,
            'position' => 2,
        ]);

        // Fill the column to its limit.
        BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::InProgress->value,
            'created_by' => $pm->id,
        ]);

        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Todo->value,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::InProgress->value,
        ])->assertSessionHasErrors('status');

        $this->assertSame(ItemStatus::Todo->value, $item->fresh()->status->value);
    }

    public function test_non_member_cannot_view_board(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('board.index', $project))->assertStatus(403);
    }

    public function test_pm_can_view_board_of_project_they_do_not_own(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $otherPm = User::factory()->create([
            'email' => 'other-pm-'.Str::random(6).'@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ProjectManager->value,
        ]);
        $project = $this->createProject([], $otherPm);

        $this->actingAs($pm);

        $this->get(route('board.index', $project))->assertOk();
    }
}
