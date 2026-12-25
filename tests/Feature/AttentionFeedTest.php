<?php

namespace Tests\Feature;

use App\Enums\BugSeverity;
use App\Enums\ItemStatus;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\BoardColumn;
use App\Models\BugReport;
use App\Models\ItemBlock;
use App\Models\Project;
use App\Models\User;
use App\Services\AttentionFeedService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttentionFeedTest extends TestCase
{
    use RefreshDatabase;

    private function roleUser(UserRole $role): User
    {
        return User::factory()->create([
            'email' => strtolower($role->value).'-'.Str::random(6).'@example.com',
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

    public function test_blocked_item_over_three_working_days_appears_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'key' => 'BLK-9',
            'title' => 'Waiting on vendor',
            'created_by' => $pm->id,
        ]);
        ItemBlock::create([
            'backlog_item_id' => $item->id,
            'reason' => 'Waiting on vendor API.',
            'owner_id' => $pm->id,
            'blocked_at' => now()->subDays(10),
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $this->assertNotEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'blocked_long'));
        $this->assertSame('high', array_first(array_filter($warnings, fn ($w) => $w['type'] === 'blocked_long'))['severity']);
    }

    public function test_recently_blocked_item_does_not_appear_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $item = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'created_by' => $pm->id,
        ]);
        ItemBlock::create([
            'backlog_item_id' => $item->id,
            'reason' => 'Just blocked.',
            'owner_id' => $pm->id,
            'blocked_at' => now()->subDay(),
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $this->assertEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'blocked_long'));
    }

    public function test_column_over_wip_limit_appears_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        BoardColumn::create([
            'project_id' => $project->id,
            'column' => ItemStatus::Todo->value,
            'wip_limit' => 2,
        ]);
        BacklogItem::factory()->count(3)->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Todo->value,
            'created_by' => $pm->id,
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $this->assertNotEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'wip_exceeded'));
    }

    public function test_column_within_wip_limit_does_not_appear_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        BoardColumn::create([
            'project_id' => $project->id,
            'column' => ItemStatus::Todo->value,
            'wip_limit' => 5,
        ]);
        BacklogItem::factory()->count(2)->create([
            'project_id' => $project->id,
            'status' => ItemStatus::Todo->value,
            'created_by' => $pm->id,
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $this->assertEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'wip_exceeded'));
    }

    public function test_open_s1_bug_appears_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        BugReport::factory()->create([
            'project_id' => $project->id,
            'severity' => BugSeverity::S1->value,
            'status' => 'open',
            'created_by' => $pm->id,
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $s1 = array_filter($warnings, fn ($w) => $w['type'] === 'open_s1_bug');
        $this->assertNotEmpty($s1);
        $this->assertSame('critical', array_first($s1)['severity']);
    }

    public function test_closed_s1_bug_does_not_appear_in_feed(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        BugReport::factory()->create([
            'project_id' => $project->id,
            'severity' => BugSeverity::S1->value,
            'status' => 'closed',
            'created_by' => $pm->id,
        ]);

        $warnings = app(AttentionFeedService::class)->feedForProject($project, $pm);

        $this->assertEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'open_s1_bug'));
    }

    public function test_feed_covers_all_projects_for_pm(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $owned = $this->createProject([], $pm);
        $other = $this->createProject();
        BugReport::factory()->create([
            'project_id' => $other->id,
            'severity' => BugSeverity::S1->value,
            'status' => 'open',
            'created_by' => $this->roleUser(UserRole::ProjectManager),
        ]);

        $warnings = app(AttentionFeedService::class)->feedForUser($pm);

        $this->assertNotEmpty(array_filter($warnings, fn ($w) => $w['type'] === 'open_s1_bug'));
    }

    public function test_attention_feed_page_renders(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->get(route('attention-feed.index'))->assertOk();
    }
}
