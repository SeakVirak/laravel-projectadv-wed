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
    }
}
