<?php

namespace Tests\Feature;

use App\Enums\SprintState;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SprintTest extends TestCase
{
    use RefreshDatabase;

    private function roleUser(UserRole $role): User
    {
        return User::factory()->create([
            'email' => strtolower($role->value).'-sprint@example.com',
            'password' => bcrypt('password'),
            'role' => $role->value,
        ]);
    }

    private function createProject(array $overrides = [], ?User $createdBy = null): Project
    {
        return Project::factory()->create(array_merge([
            'created_by' => $createdBy ?? $this->roleUser(UserRole::ProjectManager),
        ], $overrides));
    }

    private function sprintDates(): array
    {
        return [
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(10)->format('Y-m-d'),
        ];
    }

    public function test_pm_can_create_sprint(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->post(route('sprints.store', $project), array_merge([
            'name' => 'Sprint 1',
            'goal' => 'Ship the login screen',
        ], $this->sprintDates()))->assertRedirect();

        $this->assertDatabaseHas('sprints', [
            'name' => 'Sprint 1',
            'project_id' => $project->id,
            'state' => SprintState::Planned->value,
        ]);
    }

    public function test_developer_cannot_create_sprint(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $project = $this->createProject();

        $this->actingAs($dev);

        $this->post(route('sprints.store', $project), array_merge([
            'name' => 'Sprint 1',
        ], $this->sprintDates()))->assertStatus(403);

        $this->assertCount(0, $project->fresh()->sprints);
    }

    public function test_sprint_dates_cannot_overlap(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->post(route('sprints.store', $project), array_merge([
            'name' => 'Sprint 1',
        ], $this->sprintDates()))->assertRedirect();

        $response = $this->post(route('sprints.store', $project), array_merge([
            'name' => 'Sprint 2',
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(15)->format('Y-m-d'),
        ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors('sprint');

        $this->assertCount(1, $project->fresh()->sprints);
    }

    public function test_only_one_active_sprint_per_project(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $sprint1 = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));
        $sprint2 = $project->sprints()->create(array_merge([
            'name' => 'Sprint 2',
            'state' => SprintState::Planned->value,
            'created_by' => $pm->id,
        ], $this->sprintDates()));

        $this->actingAs($pm);

        $this->post(route('sprints.start', [$project, $sprint1]), [
            'capacity' => 40,
            'capacity_note' => 'Standard capacity.',
        ])->assertRedirect();

        $this->post(route('sprints.start', [$project, $sprint2]), [
            'capacity' => 40,
            'capacity_note' => 'Standard capacity.',
        ])->assertStatus(302)->assertSessionHasErrors();

        $this->assertTrue($sprint1->fresh()->isActive());
        $this->assertTrue($sprint2->fresh()->isPlanned());
    }

    public function test_start_sprint_marks_it_active(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));

        $this->actingAs($pm);

        $this->post(route('sprints.start', [$project, $sprint]), [
            'capacity' => 40,
            'capacity_note' => 'Standard capacity.',
        ])->assertRedirect();

        $this->assertTrue($sprint->fresh()->isActive());
        $this->assertSame(40, $sprint->fresh()->capacity);
    }

    public function test_start_sprint_requires_capacity_note_over_capacity(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'story_points' => 50,
            'created_by' => $project->created_by,
        ]);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));
        $sprint->items()->attach($item->id);

        $this->actingAs($pm);

        $this->post(route('sprints.start', [$project, $sprint]), [
            'capacity' => 10,
        ])->assertRedirect()->assertSessionHasErrors('capacity_note');

        $this->assertTrue($sprint->fresh()->isPlanned());
    }

    public function test_complete_sprint_moves_unfinished_items_to_backlog(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => 'in_progress',
            'created_by' => $project->created_by,
        ]);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'state' => SprintState::Active->value,
            'created_by' => $pm->id,
        ], $this->sprintDates()));
        $sprint->items()->attach($item->id);

        $this->actingAs($pm);

        $this->post(route('sprints.complete', [$project, $sprint]))->assertRedirect();

        $this->assertTrue($sprint->fresh()->isCompleted());
        $this->assertNull($item->fresh()->sprint_id);
    }

    public function test_complete_sprint_moves_unfinished_items_to_next_sprint(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'status' => 'todo',
            'created_by' => $project->created_by,
        ]);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'state' => SprintState::Active->value,
            'created_by' => $pm->id,
        ], $this->sprintDates()));
        $next = $project->sprints()->create(array_merge([
            'name' => 'Sprint 2',
            'state' => SprintState::Planned->value,
            'created_by' => $pm->id,
        ], [
            'start_date' => now()->addDays(11)->format('Y-m-d'),
            'end_date' => now()->addDays(21)->format('Y-m-d'),
        ]));
        $sprint->items()->attach($item->id);

        $this->actingAs($pm);

        $this->post(route('sprints.complete', [$project, $sprint]), [
            'next_sprint_id' => $next->id,
        ])->assertRedirect();

        $this->assertSame($next->id, $item->fresh()->sprint_id);
    }

    public function test_delete_planned_sprint_returns_items_to_backlog(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'created_by' => $project->created_by,
        ]);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));
        $sprint->items()->attach($item->id);

        $this->actingAs($pm);

        $this->delete(route('sprints.destroy', [$project, $sprint]))->assertRedirect();

        $this->assertDatabaseMissing('sprints', ['id' => $sprint->id]);
        $this->assertNull($item->fresh()->sprint_id);
    }

    public function test_add_and_remove_item_from_sprint(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'created_by' => $project->created_by,
        ]);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));

        $this->actingAs($pm);

        $this->post(route('sprints.add-item', [$project, $sprint]), [
            'backlog_item_id' => $item->id,
        ])->assertRedirect();

        $this->assertTrue($sprint->fresh()->items->contains($item->id));
        $this->assertSame($sprint->id, $item->fresh()->sprint_id);

        $this->delete(route('sprints.remove-item', [$project, $sprint, $item]))->assertRedirect();

        $this->assertFalse($sprint->fresh()->items->contains($item->id));
        $this->assertNull($item->fresh()->sprint_id);
    }

    public function test_sprint_views_render_for_pm(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $sprint = $project->sprints()->create(array_merge([
            'name' => 'Sprint 1',
            'created_by' => $pm->id,
        ], $this->sprintDates()));

        $this->actingAs($pm);

        $this->get(route('sprints.index', $project))->assertOk();
        $this->get(route('sprints.create', $project))->assertOk();
        $this->get(route('sprints.show', [$project, $sprint]))->assertOk();
        $this->get(route('sprints.edit', [$project, $sprint]))->assertOk();
    }

    public function test_non_member_cannot_view_sprints(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('sprints.index', $project))->assertStatus(403);
    }

    public function test_pm_can_view_sprints_of_project_they_do_not_own(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $otherPm = User::factory()->create([
            'email' => 'other-pm-'.Str::random(6).'@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ProjectManager->value,
        ]);
        $project = $this->createProject([], $otherPm);

        $this->actingAs($pm);

        $this->get(route('sprints.index', $project))->assertOk();
    }
}
