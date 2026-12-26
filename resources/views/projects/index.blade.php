<x-layout>
    <h1>Projects</h1>
    <div class="actions">
        @if (auth()->user()->can('create', App\Models\Project::class))
            <a href="{{ route('projects.create') }}" class="btn">+ New Project</a>
        @endif
    </div>

    <div class="card">
        @if ($projects->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="col-key">Key</th>
                            <th>Name</th>
                            <th>Profile</th>
                            <th>Criticality</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td><strong>{{ $project->key }}</strong></td>
                            <td>{{ $project->name }}</td>
                            <td>{{ $project->profile->label() }}</td>
                            <td><span class="badge badge-criticality-{{ $project->criticality->value }}">{{ $project->criticality->label() }}</span></td>
                            <td><span class="badge badge-{{ $project->status->value }}">{{ $project->status->label() }}</span></td>
                            <td class="col-actions">
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm">View</a>
                                @if (auth()->user()->can('update', $project))
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    @if ($project->status->value === 'draft')
                                        <form action="{{ route('projects.activate', $project) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm">Activate</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @else
            <p class="empty">No projects visible to you.</p>
        @endif
    </div>
</x-layout>
