<?php

namespace App\Providers;

use App\Models\BacklogItem;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\Sprint;
use App\Policies\BacklogItemPolicy;
use App\Policies\BugReportPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\SprintPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(BacklogItem::class, BacklogItemPolicy::class);
        Gate::policy(Sprint::class, SprintPolicy::class);
        Gate::policy(BugReport::class, BugReportPolicy::class);

        View::composer('components.layout', function ($view) {
            $view->with('currentProject', $this->currentProject());
        });
    }

    /**
     * The current project: from the URL when on a project-scoped route,
     * otherwise the last one opened stored in the session.
     * Only projects the user can view are returned.
     */
    private function currentProject(): ?Project
    {
        if (! auth()->check()) {
            return null;
        }

        $user = auth()->user();
        $projectId = request()->route('project')?->id ?? session('current_project_id');

        if (! $projectId) {
            return null;
        }

        $project = Project::find($projectId);

        if (! $project || ! $user->can('view', $project)) {
            session()->forget('current_project_id');

            return null;
        }

        return $project;
    }
}
