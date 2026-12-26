<?php

namespace Tests\Feature;

use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BacklogTest extends TestCase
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

    private function createItem(Project $project, array $overrides = []): BacklogItem
    {
        return BacklogItem::factory()->create(array_merge([
            'project_id' => $project->id,
            'created_by' => $project->created_by,
        ], $overrides));
    }

    public function test_pm_can_create_backlog_item(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->post(route('backlog.store', $project), [
            'key' => 'TMP-10',
            'title' => 'New story',
            'type' => ItemType::Story->value,
            'priority' => ItemPriority::High->value,
            'story_points' => 5,
            'status' => ItemStatus::Todo->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('backlog_items', ['key' => 'TMP-10', 'project_id' => $project->id]);
    }

    public function test_developer_cannot_create_backlog_item(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $project = $this->createProject();

        $this->actingAs($dev);

        $this->post(route('backlog.store', $project), [
            'key' => 'TMP-10',
            'title' => 'New story',
            'type' => ItemType::Story->value,
            'priority' => ItemPriority::High->value,
            'story_points' => 5,
            'status' => ItemStatus::Todo->value,
        ])->assertStatus(403);
    }

    public function test_item_can_belong_to_an_epic(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $epic = BacklogItem::factory()->epic()->create([
            'project_id' => $project->id,
            'key' => 'TMP-1',
            'created_by' => $pm->id,
        ]);

        $story = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'epic_id' => $epic->id,
            'type' => ItemType::Story->value,
            'key' => 'TMP-2',
            'created_by' => $pm->id,
        ]);

        $this->assertSame($epic->id, $story->fresh()->epic->id);
        $this->assertTrue($epic->fresh()->children->contains($story->id));
    }

    public function test_developer_sees_only_items_in_their_projects(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $owned = $this->createProject([], $pm);
        $owned->users()->attach($dev);
        $other = $this->createProject([], $pm);

        $this->createItem($owned, ['key' => 'OWN-1', 'title' => 'Owned item']);
        $this->createItem($other, ['key' => 'OTHER-1', 'title' => 'Other item']);

        $this->actingAs($dev);

        $this->get(route('backlog.index', $owned))->assertOk()->assertSee('OWN-1')->assertDontSee('OTHER-1');
    }

    public function test_reorder_saves_positions(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $item1 = $this->createItem($project, ['key' => 'A-1', 'position' => 1]);
        $item2 = $this->createItem($project, ['key' => 'A-2', 'position' => 2]);
        $item3 = $this->createItem($project, ['key' => 'A-3', 'position' => 3]);

        $this->post(route('backlog.reorder', $project), [
            'order' => [$item3->id, $item1->id, $item2->id],
        ])->assertRedirect();

        $this->assertSame(1, BacklogItem::find($item3->id)->fresh()->position);
        $this->assertSame(2, BacklogItem::find($item1->id)->fresh()->position);
        $this->assertSame(3, BacklogItem::find($item2->id)->fresh()->position);
    }

    public function test_item_key_must_be_unique_within_project(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->createItem($project, ['key' => 'DUP-1']);

        $this->post(route('backlog.store', $project), [
            'key' => 'DUP-1',
            'title' => 'Duplicate',
            'type' => ItemType::Task->value,
            'priority' => ItemPriority::Low->value,
            'story_points' => 1,
            'status' => ItemStatus::Todo->value,
        ])->assertSessionHasErrors('key');

        $this->assertCount(1, BacklogItem::where('key', 'DUP-1')->where('project_id', $project->id)->get());
    }

    public function test_block_and_unblock_item(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = $this->createItem($project, ['key' => 'BLK-1']);

        $this->actingAs($pm);

        $this->post(route('backlog.block', [$project, $item]), [
            'reason' => 'Waiting on API',
            'owner_id' => $pm->id,
        ])->assertRedirect();

        $this->assertTrue($item->fresh()->isBlocked());
        $this->assertSame('Waiting on API', $item->fresh()->activeBlock->reason);

        $this->post(route('backlog.unblock', [$project, $item]))->assertRedirect();

        $this->assertFalse($item->fresh()->isBlocked());
    }

    public function test_developer_can_move_item_status_on_board(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $project->users()->attach($dev);
        $item = $this->createItem($project, ['key' => 'MV-1', 'status' => ItemStatus::Todo->value]);

        $this->actingAs($dev);

        $this->post(route('backlog.move', [$project, $item]), [
            'status' => ItemStatus::InProgress->value,
        ])->assertRedirect();

        $this->assertSame(ItemStatus::InProgress->value, $item->fresh()->status->value);
        $this->assertNotNull($item->fresh()->started_at);
    }

    public function test_non_member_cannot_view_backlog(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('backlog.index', $project))->assertStatus(403);
    }

    public function test_pm_can_view_backlog_of_project_they_do_not_own(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $otherPm = User::factory()->create([
            'email' => 'other-pm-'.Str::random(6).'@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ProjectManager->value,
        ]);
        $project = $this->createProject([], $otherPm);

        $this->actingAs($pm);

        $this->get(route('backlog.index', $project))->assertOk();
    }
}
