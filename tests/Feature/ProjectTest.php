<?php

namespace Tests\Feature;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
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

    public function test_pm_can_create_a_project_as_draft(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);

        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'TMP',
            'name' => 'Temporary Tracking',
            'objective' => 'Track temporary work items.',
            'team_size' => 4,
            'duration_weeks' => 8,
            'external_customer' => false,
            'contract' => false,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['key' => 'TMP']);
        $this->assertSame(ProjectStatus::Draft->value, Project::where('key', 'TMP')->first()->status->value);
    }

    public function test_admin_can_create_a_project(): void
    {
        $admin = $this->roleUser(UserRole::Admin);

        $this->actingAs($admin);

        $this->post('/projects', [
            'key' => 'WEB',
            'name' => 'Website Redesign',
            'team_size' => 6,
            'duration_weeks' => 12,
            'external_customer' => true,
            'contract' => false,
            'criticality' => ProjectCriticality::High->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['key' => 'WEB']);
    }

    public function test_developer_cannot_create_a_project(): void
    {
        $dev = $this->roleUser(UserRole::Developer);

        $this->actingAs($dev);

        $this->post('/projects', [
            'key' => 'DEV',
            'name' => 'Dev Project',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertStatus(403);

        $this->assertDatabaseMissing('projects', ['key' => 'DEV']);
    }

    public function test_qa_cannot_create_a_project(): void
    {
        $qa = $this->roleUser(UserRole::QA);

        $this->actingAs($qa);

        $this->post('/projects', [
            'key' => 'QA1',
            'name' => 'QA Project',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertStatus(403);

        $this->assertDatabaseMissing('projects', ['key' => 'QA1']);
    }

    public function test_product_owner_cannot_create_a_project(): void
    {
        $po = $this->roleUser(UserRole::ProductOwner);

        $this->actingAs($po);

        $this->post('/projects', [
            'key' => 'PO1',
            'name' => 'PO Project',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertStatus(403);

        $this->assertDatabaseMissing('projects', ['key' => 'PO1']);
    }

    public function test_project_key_must_be_unique(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->createProject(['key' => 'DUP', 'name' => 'First'], $pm);

        $this->post('/projects', [
            'key' => 'DUP',
            'name' => 'Second',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertSessionHasErrors('key');

        $this->assertCount(1, Project::where('key', 'DUP')->get());
    }

    public function test_pm_can_activate_a_draft_project(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject(['status' => ProjectStatus::Draft->value], $pm);

        $this->actingAs($pm);

        $this->post(route('projects.activate', $project))->assertRedirect();

        $this->assertSame(ProjectStatus::Active->value, $project->fresh()->status->value);
    }

    public function test_developer_cannot_activate_a_project(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject(['status' => ProjectStatus::Draft->value], $pm);

        $this->actingAs($dev);

        $this->post(route('projects.activate', $project))->assertStatus(403);

        $this->assertSame(ProjectStatus::Draft->value, $project->fresh()->status->value);
    }

    public function test_a_member_can_view_a_project_they_belong_to(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);
        $project->users()->attach($dev);

        $this->actingAs($dev);

        $this->get(route('projects.show', $project))->assertOk();
    }

    public function test_a_non_member_developer_cannot_view_a_project(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('projects.show', $project))->assertStatus(403);
    }

    public function test_pm_sees_all_projects_on_the_index(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->createProject(['key' => 'AAA', 'name' => 'AAA'], $pm);
        $this->createProject(['key' => 'BBB', 'name' => 'BBB'], $pm);

        $this->actingAs($pm);

        $this->get('/projects')->assertOk()->assertSee('AAA')->assertSee('BBB');
    }

    public function test_developer_sees_only_projects_they_belong_to(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->createProject(['key' => 'OWN', 'name' => 'Owned'], $pm)->users()->attach($dev);
        $this->createProject(['key' => 'OTHER', 'name' => 'Other'], $pm);

        $this->actingAs($dev);

        $this->get('/projects')->assertOk()->assertSee('OWN')->assertDontSee('OTHER');
    }

    public function test_developer_cannot_edit_a_project_they_do_not_belong_to(): void
    {
        $dev = $this->roleUser(UserRole::Developer);
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject([], $pm);

        $this->actingAs($dev);

        $this->get(route('projects.edit', $project))->assertStatus(403);
    }

    public function test_pm_can_update_a_project(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $project = $this->createProject(['name' => 'Old Name'], $pm);

        $this->actingAs($pm);

        $this->patch(route('projects.update', $project), [
            'name' => 'New Name',
            'team_size' => 5,
            'duration_weeks' => 10,
            'criticality' => ProjectCriticality::Medium->value,
        ])->assertRedirect();

        $this->assertSame('New Name', $project->fresh()->name);
    }

    public function test_profile_suggestion_external_customer_is_formal(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'EXT',
            'name' => 'External',
            'team_size' => 2,
            'duration_weeks' => 4,
            'external_customer' => true,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertRedirect();

        $this->assertSame(ProjectProfile::Formal->value, Project::where('key', 'EXT')->first()->profile->value);
    }

    public function test_profile_suggestion_contract_is_formal(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'CON',
            'name' => 'Contract',
            'team_size' => 2,
            'duration_weeks' => 4,
            'contract' => true,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertRedirect();

        $this->assertSame(ProjectProfile::Formal->value, Project::where('key', 'CON')->first()->profile->value);
    }

    public function test_profile_suggestion_high_criticality_is_formal(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'HIC',
            'name' => 'High Crit',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::High->value,
        ])->assertRedirect();

        $this->assertSame(ProjectProfile::Formal->value, Project::where('key', 'HIC')->first()->profile->value);
    }

    public function test_profile_suggestion_small_short_project_is_lite(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'LIT',
            'name' => 'Lite',
            'team_size' => 2,
            'duration_weeks' => 4,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertRedirect();

        $this->assertSame(ProjectProfile::Lite->value, Project::where('key', 'LIT')->first()->profile->value);
    }

    public function test_profile_suggestion_larger_project_is_standard(): void
    {
        $pm = $this->roleUser(UserRole::ProjectManager);
        $this->actingAs($pm);

        $this->post('/projects', [
            'key' => 'STD',
            'name' => 'Standard',
            'team_size' => 5,
            'duration_weeks' => 10,
            'criticality' => ProjectCriticality::Low->value,
        ])->assertRedirect();

        $this->assertSame(ProjectProfile::Standard->value, Project::where('key', 'STD')->first()->profile->value);
    }
}
