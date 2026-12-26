<x-layout>
    <h1>{{ $project->key }} — Sprints</h1>
    <x-project-nav :project="$project" />

    <div class="actions">
        @if (auth()->user()->can('create', $project))
            <a href="{{ route('sprints.create', $project) }}" class="btn">+ New Sprint</a>
        @endif
    </div>

    <div class="card">
        @if ($sprints->count())
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>State</th>
                        <th>Dates</th>
                        <th class="col-num">Capacity</th>
                        <th class="col-num">Points</th>
                        <th class="col-num">Items</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sprints as $sprint)
                        <tr>
                            <td><strong>{{ $sprint->name }}</strong></td>
                            <td>
                                <span class="badge {{ $sprint->state->badgeClass() }}">
                                    {{ $sprint->state->label() }}
                                </span>
                            </td>
                            <td>
                                {{ $sprint->start_date?->format('M j') }} — {{ $sprint->end_date?->format('M j') }}
                            </td>
                            <td class="col-num">{{ $sprint->capacity ?? '—' }}</td>
                            <td class="col-num">{{ $sprint->totalPoints() }}</td>
                            <td class="col-num">{{ $sprint->items->count() }}</td>
                            <td class="col-actions">
                                <a href="{{ route('sprints.show', [$project, $sprint]) }}" class="btn btn-sm">View</a>
                                @if (auth()->user()->can('update', $sprint))
                                    <a href="{{ route('sprints.edit', [$project, $sprint]) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @endif
                                @if (auth()->user()->can('start', $sprint))
                                    <form method="POST" action="{{ route('sprints.start', [$project, $sprint]) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary">Start</button>
                                    </form>
                                @endif
                                @if (auth()->user()->can('complete', $sprint))
                                    <form method="POST" action="{{ route('sprints.complete', [$project, $sprint]) }}" style="display:inline;" onsubmit="return confirm('Complete this sprint? Unfinished items move to the next sprint or backlog.')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary">Complete</button>
                                    </form>
                                @endif
                                @if (auth()->user()->can('delete', $sprint))
                                    <form method="POST" action="{{ route('sprints.destroy', [$project, $sprint]) }}" style="display:inline;" onsubmit="return confirm('Delete this sprint? Its items return to the backlog.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @else
            <p class="empty">No sprints yet. Create one to start planning.</p>
        @endif
    </div>
</x-layout>
