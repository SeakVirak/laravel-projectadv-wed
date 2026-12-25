<x-layout>
    <h1>{{ $project->key }} — Bug Report</h1>

    <div class="card">
        <div style="display:flex; gap:1rem; align-items:flex-start; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0 0 0.25rem;">{{ $bug->title }}</h2>
                <p class="hint">Reported by {{ optional($bug->createdBy)->name ?? '—' }}</p>
            </div>
            <div style="margin-left:auto;">
                <span class="badge {{ $bug->severity->badgeClass() }}">{{ $bug->severity->label() }}</span>
                <p class="hint">Where found: {{ $bug->where_found->label() }}</p>
                <p class="hint">Status: {{ ucfirst($bug->status) }}</p>
                @if ($bug->relatedItem)
                    <p class="hint">Related item: <a href="{{ route('backlog.show', [$project, $bug->relatedItem]) }}">{{ $bug->relatedItem->key }}</a></p>
                @endif
                @if ($bug->sprint)
                    <p class="hint">Sprint: {{ $bug->sprint->name }}</p>
                @endif
            </div>
        </div>

        <div style="margin-top:1rem;">
            <h3>Steps to reproduce</h3>
            <p>{{ $bug->steps }}</p>
        </div>

        <div style="margin-top:1rem;">
            <h3>Expected result</h3>
            <p>{{ $bug->expected_result }}</p>
        </div>

        <div style="margin-top:1rem;">
            <h3>Actual result</h3>
            <p>{{ $bug->actual_result }}</p>
        </div>

        <div class="actions" style="margin-top:1rem;">
            <a href="{{ route('bugs.index', $project) }}" class="btn btn-secondary">Back to bug reports</a>
            @if (auth()->user()->can('update', $bug))
                <a href="{{ route('bugs.edit', [$project, $bug]) }}" class="btn btn-sm btn-secondary">Edit</a>
            @endif
        </div>
    </div>
</x-layout>
