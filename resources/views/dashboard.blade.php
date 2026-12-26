<x-layout>
    <div class="page-header">
        <h1>Dashboard</h1>
        <p class="subtitle">Welcome back, <strong>{{ auth()->user()->name }}</strong>.</p>
    </div>

    <div class="card">
        <h2>{{ $greeting }}, <strong>{{ auth()->user()->name }}</strong>.</h2>
        <p class="hint">{{ auth()->user()->role->label() }} · {{ $projects->count() }} project{{ $projects->count() !== 1 ? 's' : '' }} visible to you.</p>
    </div>

    <div class="card">
        <h2>Projects</h2>
        @if ($projects->count())
            <div class="card-grid">
                @foreach ($projects as $project)
                    <article class="card card--flat">
                        <div class="card-project">
                            <span class="card-key">{{ $project->key }}</span>
                            <a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                        </div>
                        <p class="hint">{{ $project->profile->label() }} profile</p>
                        <div class="card-actions">
                            <span class="badge badge-{{ $project->status->value }}">{{ $project->status->label() }}</span>
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm">View</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p class="empty">No projects visible to you.</p>
                @if (auth()->user()->can('create', App\Models\Project::class))
                    <a href="{{ route('projects.create') }}" class="btn">+ New Project</a>
                @endif
            </div>
        @endif
    </div>
</x-layout>
