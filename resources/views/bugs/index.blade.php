<x-layout>
    <h1>{{ $project->key }} — Bug Reports</h1>
    <x-project-nav :project="$project" />

    <div class="actions">
        @if (auth()->user()->can('create', $project))
            <a href="{{ route('bugs.create', $project) }}" class="btn">+ Report Bug</a>
        @endif
    </div>

    <div class="card">
        @if ($bugs->count())
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Severity</th>
                        <th>Where found</th>
                        <th>Status</th>
                        <th>Related item</th>
                        <th>Sprint</th>
                        <th>Reported by</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bugs as $bug)
                        <tr>
                            <td><strong>{{ $bug->title }}</strong></td>
                            <td><span class="badge {{ $bug->severity->badgeClass() }}">{{ $bug->severity->label() }}</span></td>
                            <td>{{ $bug->where_found->label() }}</td>
                            <td>{{ ucfirst($bug->status) }}</td>
                            <td>
                                @if ($bug->relatedItem)
                                    <a href="{{ route('backlog.show', [$project, $bug->relatedItem]) }}">{{ $bug->relatedItem->key }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($bug->sprint)
                                    {{ $bug->sprint->name }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ optional($bug->createdBy)->name ?? '—' }}</td>
                            <td class="col-actions">
                                <a href="{{ route('bugs.show', [$project, $bug]) }}" class="btn btn-sm">View</a>
                                @if (auth()->user()->can('update', $bug))
                                    <a href="{{ route('bugs.edit', [$project, $bug]) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @endif
                                @if (auth()->user()->can('delete', $bug))
                                    <form method="POST" action="{{ route('bugs.destroy', [$project, $bug]) }}" style="display:inline;" onsubmit="return confirm('Delete this bug report?')">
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
            <p class="empty">No bug reports yet.</p>
        @endif
    </div>
</x-layout>
