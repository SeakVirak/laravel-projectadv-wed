<x-layout>
    <h1>{{ $backlogItem->key }} — {{ $backlogItem->title }}</h1>

    <div class="card">
        <p><strong>Project:</strong> {{ $project->key }} — {{ $project->name }}</p>
        <p><strong>Type:</strong> {{ $backlogItem->type->label() }}&nbsp;&nbsp;<strong>Priority:</strong> {{ $backlogItem->priority->label() }}</p>
        <p><strong>Status:</strong> {{ $backlogItem->status->label() }}&nbsp;&nbsp;<strong>Story points:</strong> {{ $backlogItem->story_points }}</p>
        <p><strong>Assignee:</strong> {{ optional($backlogItem->assignee)->name ?? '—' }}</p>
        <p><strong>Age in status:</strong> {{ $backlogItem->ageInStatusWorkingDays() }} working day(s)</p>
        <p><strong>Reopened:</strong> {{ $backlogItem->reopened_count }} time(s)</p>

        @if ($backlogItem->description)
            <p><strong>Description:</strong> {{ $backlogItem->description }}</p>
        @endif
        @if ($backlogItem->acceptance_criteria)
            <p><strong>Acceptance criteria:</strong> {{ $backlogItem->acceptance_criteria }}</p>
        @endif

        @if ($backlogItem->isBlocked())
            <div class="flash flash-error">
                <strong>Blocked:</strong> {{ $backlogItem->activeBlock->reason }} (owner: {{ optional($backlogItem->activeBlock->owner)->name }})
                — {{ $backlogItem->daysBlocked() }} day(s) blocked.
                <form action="{{ route('backlog.unblock', [$project, $backlogItem]) }}" method="POST" style="display:inline; margin-left: 1rem;">
                    @csrf
                    <button type="submit" class="btn btn-sm">Unblock</button>
                </form>
            </div>
        @else
            @if (auth()->user()->can('update', $backlogItem))
                <form action="{{ route('backlog.block', [$project, $backlogItem]) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="reason" value="">
                    <input type="hidden" name="owner_id" value="{{ auth()->id() }}">
                    <button type="submit" class="btn btn-sm btn-danger">Block item</button>
                </form>
            @endif
        @endif
    </div>

    <div class="card">
        <h2>Status history</h2>
        @if ($backlogItem->statusHistory->count())
            <table>
                <thead>
                    <tr><th>From</th><th>To</th><th>Changed by</th><th>When</th></tr>
                </thead>
                <tbody>
                    @foreach ($backlogItem->statusHistory as $h)
                        <tr>
                            <td>{{ $h->from_status ?? '—' }}</td>
                            <td>{{ $h->to_status }}</td>
                            <td>{{ optional($h->changedBy)->name }}</td>
                            <td>{{ $h->changed_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">No status history yet.</p>
        @endif
    </div>

    <div class="actions">
        <a href="{{ route('backlog.index', $project) }}" class="btn btn-secondary">Back to backlog</a>
        @if (auth()->user()->can('update', $backlogItem))
            <a href="{{ route('backlog.edit', [$project, $backlogItem]) }}" class="btn btn-secondary">Edit</a>
        @endif
        @if (auth()->user()->can('delete', $backlogItem))
            <form action="{{ route('backlog.destroy', [$project, $backlogItem]) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</button>
            </form>
        @endif
    </div>
</x-layout>
