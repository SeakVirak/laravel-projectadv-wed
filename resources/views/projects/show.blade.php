<x-layout>
    <h1>{{ $project->key }} — {{ $project->name }}</h1>
    <x-project-nav :project="$project" />

    <div class="card">
        <p><strong>Objective:</strong> {{ $project->objective ?? '—' }}</p>
        <p><strong>Team size:</strong> {{ $project->team_size }}&nbsp;&nbsp;<strong>Duration:</strong> {{ $project->duration_weeks }} weeks</p>
        <p><strong>Profile:</strong> {{ $project->profile->label() }}&nbsp;&nbsp;<strong>Criticality:</strong>
            <span class="badge badge-criticality-{{ $project->criticality->value }}">{{ $project->criticality->label() }}</span></p>
        <p><strong>External customer:</strong> {{ $project->external_customer ? 'Yes' : 'No' }}&nbsp;&nbsp;<strong>Contract:</strong> {{ $project->contract ? 'Yes' : 'No' }}</p>
        <p><strong>Status:</strong> <span class="badge badge-{{ $project->status->value }}">{{ $project->status->label() }}</span></p>
        <p><strong>Created by:</strong> {{ optional($project->createdBy)->name ?? '—' }}</p>
    </div>

    <div class="card">
        <h2>Team</h2>
        @if ($project->users->count())
            <ul>
                @foreach ($project->users as $member)
                    <li>{{ $member->name }} — <span class="role-badge">{{ $member->role->label() }}</span></li>
                @endforeach
            </ul>
        @else
            <p class="empty">No team members assigned.</p>
        @endif
    </div>

    <div class="actions">
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to projects</a>
        @if (auth()->user()->can('update', $project))
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit</a>
            @if ($project->status->value === 'draft')
                <form action="{{ route('projects.activate', $project) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn">Activate project</button>
                </form>
            @endif
        @endif
    </div>
</x-layout>
