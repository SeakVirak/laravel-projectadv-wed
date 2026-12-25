<x-layout>
    <h1>Dashboard</h1>
    <div class="card">
        <p>Signed in as <strong>{{ auth()->user()->name }}</strong> (<span class="role-badge">{{ auth()->user()->role->label() }}</span>).</p>
        <p>{{ auth()->user()->canCreateProjects() ? 'You can create projects and sprints.' : 'You see only the projects you belong to.' }}</p>
    </div>

    <div class="card">
        <h2>Projects</h2>
        @if ($projects->count())
            <table>
                <thead>
                    <tr>
                        <th class="col-key">Key</th>
                        <th>Name</th>
                        <th>Profile</th>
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
                            <td><span class="badge badge-{{ $project->status->value }}">{{ $project->status->label() }}</span></td>
                            <td class="col-actions">
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">No projects visible to you.</p>
        @endif
    </div>
</x-layout>
