<x-layout>
    <h1>{{ $project->key }} — {{ $sprint->name }}</h1>

    <div class="card">
        <div style="display:flex; gap:1rem; align-items:flex-start; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0 0 0.25rem;">{{ $sprint->name }}</h2>
                <p class="hint">{{ $sprint->goal ?? 'No goal set.' }}</p>
            </div>
            <div style="margin-left:auto;">
                <span class="badge {{ $sprint->state->badgeClass() }}">{{ $sprint->state->label() }}</span>
                @if ($sprint->start_date && $sprint->end_date)
                    <p class="hint">{{ $sprint->start_date->format('M j, Y') }} — {{ $sprint->end_date->format('M j, Y') }}</p>
                @endif
                <p class="hint">{{ $sprint->totalPoints() }} points across {{ $sprint->items->count() }} item{{ $sprint->items->count() !== 1 ? 's' : '' }}.</p>
                @if ($sprint->capacity)
                    <p class="hint">Capacity: {{ $sprint->capacity }} points{{ $sprint->capacity_note ? ' — ' . e($sprint->capacity_note) : '' }}</p>
                @endif
            </div>
        </div>

        <div class="actions" style="margin-top:1rem;">
            <a href="{{ route('sprints.index', $project) }}" class="btn btn-secondary">Back to sprints</a>
            @if (auth()->user()->can('update', $sprint))
                <a href="{{ route('sprints.edit', [$project, $sprint]) }}" class="btn btn-sm btn-secondary">Edit</a>
            @endif
        </div>

        @if ($sprint->isPlanned())
            <div class="card" style="margin-top:1rem;">
                <h3>Start checklist</h3>
                <ul>
                    <li>{{ $checklist['total_points'] }} points planned vs {{ $checklist['capacity'] }} capacity{{ $checklist['points_over_capacity'] ? ' (over capacity — a capacity note is required to start)' : '' }}</li>
                    <li>{{ $checklist['unassigned_count'] }} item{{ $checklist['unassigned_count'] !== 1 ? 's' : '' }} without an assignee</li>
                    <li>Goal: {{ $checklist['goal_set'] ? 'set' : 'not set' }}</li>
                </ul>

                @if (auth()->user()->can('start', $sprint))
                    <form method="POST" action="{{ route('sprints.start', [$project, $sprint]) }}" style="margin-top:1rem;">
                        @csrf
                        <div class="form-group" style="display:inline-block; min-width:200px;">
                            <label for="capacity">Capacity (points)</label>
                            <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $sprint->capacity) }}" min="0">
                        </div>
                        <div class="form-group" style="display:inline-block; min-width:260px;">
                            <label for="capacity_note">Capacity note <span class="hint">(required if points exceed capacity)</span></label>
                            <input id="capacity_note" type="text" name="capacity_note" value="{{ old('capacity_note', $sprint->capacity_note) }}">
                        </div>
                        <div class="form-group" style="display:inline-block; min-width:260px;">
                            <label for="goal">Goal</label>
                            <input id="goal" type="text" name="goal" value="{{ old('goal', $sprint->goal) }}">
                        </div>
                        <button type="submit" class="btn">Start sprint</button>
                    </form>
                @endif

                @if (auth()->user()->can('delete', $sprint))
                    <form method="POST" action="{{ route('sprints.destroy', [$project, $sprint]) }}" style="display:inline; margin-top:1rem;" onsubmit="return confirm('Delete this sprint? Its items return to the backlog.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-secondary">Delete sprint</button>
                    </form>
                @endif
            </div>
        @endif

        @if ($sprint->isActive())
            <div class="card" style="margin-top:1rem;">
                <h3>Complete sprint</h3>
                <p>Unfinished items move to the next sprint or back to the top of the backlog.</p>

                @if (auth()->user()->can('complete', $sprint))
                    <form method="POST" action="{{ route('sprints.complete', [$project, $sprint]) }}" style="margin-top:1rem;">
                        @csrf
                        <div class="form-group" style="display:inline-block; min-width:260px;">
                            <label for="next_sprint_id">Next sprint for unfinished items (optional)</label>
                            <select id="next_sprint_id" name="next_sprint_id">
                                <option value="">Backlog</option>
                                @foreach ($nextSprints as $next)
                                    <option value="{{ $next->id }}">{{ $next->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn" onclick="return confirm('Complete this sprint?')">Complete sprint</button>
                    </form>
                @endif
            </div>
        @endif

        @if ($sprint->items->count())
            <h3 style="margin-top:1.5rem;">Items</h3>
            <table>
                <thead>
                    <tr>
                        <th class="col-key">Key</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Priority</th>
                        <th class="col-num">Points</th>
                        <th>Assignee</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sprint->items as $item)
                        <tr>
                            <td><strong>{{ $item->key }}</strong></td>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge" style="background: #e5e7eb; color: #374151;">{{ $item->type->label() }}</span></td>
                            <td><span class="badge">{{ $item->priority->label() }}</span></td>
                            <td class="col-num">{{ $item->story_points }}</td>
                            <td>{{ optional($item->assignee)->name ?? '—' }}</td>
                            <td class="col-actions">
                                <a href="{{ route('backlog.show', [$project, $item]) }}" class="btn btn-sm">View</a>
                                @if (auth()->user()->can('update', $sprint) && ! $sprint->isCompleted())
                                    <form method="POST" action="{{ route('sprints.remove-item', [$project, $sprint, $item]) }}" style="display:inline;" onsubmit="return confirm('Remove {{ $item->key }} from this sprint?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary">Remove</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if (auth()->user()->can('update', $sprint) && ! $sprint->isCompleted() && $availableItems->count())
            <div class="card" style="margin-top:1rem;">
                <h3>Add item from backlog</h3>
                <p class="hint">Items already in a sprint or completed are not listed.</p>
                <form method="POST" action="{{ route('sprints.add-item', [$project, $sprint]) }}">
                    @csrf
                    <div class="form-group" style="display:inline-block; min-width:300px;">
                        <label for="backlog_item_id">Item</label>
                        <select id="backlog_item_id" name="backlog_item_id">
                            @foreach ($availableItems as $item)
                                <option value="{{ $item->id }}">{{ $item->key }} — {{ $item->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn">Add item</button>
                </form>
            </div>
        @endif

        @if ($sprint->bugReports->count())
            <h3 style="margin-top:1.5rem;">Bug reports</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sprint->bugReports as $bug)
                        <tr>
                            <td>{{ $bug->title }}</td>
                            <td><span class="badge {{ $bug->severity->badgeClass() }}">{{ $bug->severity->label() }}</span></td>
                            <td>{{ ucfirst($bug->status) }}</td>
                            <td class="col-actions">
                                <a href="{{ route('bugs.show', [$project, $bug]) }}" class="btn btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-layout>
