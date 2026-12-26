<?php

namespace Tests\Feature;

use App\Enums\BugSeverity;
use App\Enums\BugWhereFound;
use App\Enums\SprintState;
use App\Enums\UserRole;
use App\Models\BacklogItem;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BugReportTest extends TestCase
{
    use RefreshDatabase;

    private function roleUser(UserRole $role): User
    {
        return User::factory()->create([
            'email' => strtolower($role->value).'-bug@example.com',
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

    public function test_team_member_can_report_bug(): void
    {
        $qa = $this->roleUser(UserRole::QA);
        $project = $this->createProject();
        $project->users()->attach($qa);

        $this->actingAs($qa);

        $this->post(route('bugs.store', $project), [
            'title' => 'Login crashes on submit',
            'severity' => BugSeverity::S2->value,
            'where_found' => BugWhereFound::Production->value,
            'steps' => 'Enter credentials and click submit.',
            'expected_result' => 'User is signed in.',
            'actual_result' => 'Application crashes.',
        ])->assertRedirect();

        $this->assertDatabaseHas('bug_reports', [
            'title' => 'Login crashes on submit',
            'project_id' => $project->id,
            'status' => 'open',
        ]);
    }

    public function test_user_outside_project_cannot_report_bug(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $project = $this->createProject();

        $this->actingAs($dev);

        $this->post(route('bugs.store', $project), [
            'title' => 'Outside bug',
            'severity' => BugSeverity::S3->value,
            'where_found' => BugWhereFound::Staging->value,
            'steps' => 'x',
            'expected_result' => 'y',
            'actual_result' => 'z',
        ])->assertStatus(403);

        $this->assertCount(0, $project->fresh()->bugReports);
    }

    public function test_s1_bug_is_added_to_active_sprint(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $sprint = $project->sprints()->create([
            'name' => 'Active Sprint',
            'state' => SprintState::Active->value,
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(10)->format('Y-m-d'),
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('bugs.store', $project), [
            'title' => 'Critical production bug',
            'severity' => BugSeverity::S1->value,
            'where_found' => BugWhereFound::Production->value,
            'steps' => 'x',
            'expected_result' => 'y',
            'actual_result' => 'z',
        ])->assertRedirect();

        $bug = BugReport::where('title', 'Critical production bug')->first();
        $this->assertSame($sprint->id, $bug->sprint_id);
    }

    public function test_s3_bug_moves_related_item_to_top_of_backlog(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $first = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'position' => 1,
            'created_by' => $pm->id,
        ]);
        $second = BacklogItem::factory()->create([
            'project_id' => $project->id,
            'position' => 2,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('bugs.store', $project), [
            'title' => 'Minor glitch',
            'severity' => BugSeverity::S3->value,
            'where_found' => BugWhereFound::Staging->value,
            'steps' => 'x',
            'expected_result' => 'y',
            'actual_result' => 'z',
            'related_item_id' => $second->id,
        ])->assertRedirect();

        $this->assertSame(1, $second->fresh()->position);
        $this->assertSame(2, $first->fresh()->position);
    }

    public function test_s2_bug_is_not_assigned_to_sprint(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $project->sprints()->create([
            'name' => 'Active Sprint',
            'state' => SprintState::Active->value,
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(10)->format('Y-m-d'),
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->post(route('bugs.store', $project), [
            'title' => 'High priority bug',
            'severity' => BugSeverity::S2->value,
            'where_found' => BugWhereFound::UserTesting->value,
            'steps' => 'x',
            'expected_result' => 'y',
            'actual_result' => 'z',
        ])->assertRedirect();

        $bug = BugReport::where('title', 'High priority bug')->first();
        $this->assertNull($bug->sprint_id);
    }

    public function test_bug_report_requires_title_and_severity(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($pm);

        $this->post(route('bugs.store', $project), [
            'title' => '',
            'severity' => '',
            'where_found' => BugWhereFound::Staging->value,
            'steps' => 'x',
            'expected_result' => 'y',
            'actual_result' => 'z',
        ])->assertRedirect()->assertSessionHasErrors(['title', 'severity']);
    }

    public function test_bug_report_views_render(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $bug = BugReport::factory()->create([
            'project_id' => $project->id,
            'created_by' => $pm->id,
        ]);

        $this->actingAs($pm);

        $this->get(route('bugs.index', $project))->assertOk();
        $this->get(route('bugs.create', $project))->assertOk();
        $this->get(route('bugs.show', [$project, $bug]))->assertOk();
        $this->get(route('bugs.edit', [$project, $bug]))->assertOk();
    }

    public function test_pm_can_update_and_delete_any_bug(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $bug = BugReport::factory()->create([
            'project_id' => $project->id,
            'created_by' => $pm->id,
            'status' => 'open',
        ]);

        $this->actingAs($pm);

        $this->patch(route('bugs.update', [$project, $bug]), [
            'status' => 'closed',
        ])->assertRedirect();

        $this->assertSame('closed', $bug->fresh()->status);

        $this->delete(route('bugs.destroy', [$project, $bug]))->assertRedirect();
        $this->assertDatabaseMissing('bug_reports', ['id' => $bug->id]);
    }

    public function test_non_pm_cannot_delete_bug(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $project->users()->attach($dev);
        $bug = BugReport::factory()->create([
            'project_id' => $project->id,
            'created_by' => $dev->id,
        ]);

        $this->actingAs($dev);

        $this->delete(route('bugs.destroy', [$project, $bug]))->assertStatus(403);
        $this->assertDatabaseHas('bug_reports', ['id' => $bug->id]);
    }

    public function test_non_member_cannot_view_bugs(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('bugs.index', $project))->assertStatus(403);
    }

    public function test_pm_can_view_bugs_of_project_they_do_not_own(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $otherPm = User::factory()->create([
            'email' => 'other-pm-'.Str::random(6).'@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ProjectManager->value,
        ]);
        $project = $this->createProject([], $otherPm);

        $this->actingAs($pm);

        $this->get(route('bugs.index', $project))->assertOk();
    }
}
