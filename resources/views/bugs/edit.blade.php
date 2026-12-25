<x-layout>
    <h1>{{ $project->key }} — Edit Bug Report</h1>

    <div class="card">
        <form method="POST" action="{{ route('bugs.update', [$project, $bug]) }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $bug->title) }}" required>
            </div>
            <div class="form-group">
                <label for="severity">Severity</label>
                <select id="severity" name="severity">
                    @foreach (\App\Enums\BugSeverity::cases() as $severity)
                        <option value="{{ $severity->value }}" {{ old('severity', $bug->severity->value) === $severity->value ? 'selected' : '' }}>
                            {{ $severity->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="where_found">Where found</label>
                <select id="where_found" name="where_found">
                    @foreach (\App\Enums\BugWhereFound::cases() as $where)
                        <option value="{{ $where->value }}" {{ old('where_found', $bug->where_found->value) === $where->value ? 'selected' : '' }}>
                            {{ $where->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="related_item_id">Related item (optional)</label>
                <select id="related_item_id" name="related_item_id">
                    <option value="" {{ old('related_item_id', $bug->related_item_id) === null ? 'selected' : '' }}>None</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" {{ old('related_item_id', $bug->related_item_id) === $item->id ? 'selected' : '' }}>
                            {{ $item->key }} — {{ $item->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="open" {{ old('status', $bug->status) === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ old('status', $bug->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="form-group">
                <label for="steps">Steps to reproduce</label>
                <textarea id="steps" name="steps" rows="4">{{ old('steps', $bug->steps) }}</textarea>
            </div>
            <div class="form-group">
                <label for="expected_result">Expected result</label>
                <textarea id="expected_result" name="expected_result" rows="3">{{ old('expected_result', $bug->expected_result) }}</textarea>
            </div>
            <div class="form-group">
                <label for="actual_result">Actual result</label>
                <textarea id="actual_result" name="actual_result" rows="3">{{ old('actual_result', $bug->actual_result) }}</textarea>
            </div>
            <button type="submit" class="btn">Update Bug Report</button>
        </form>
    </div>

    <div class="actions">
        <a href="{{ route('bugs.show', [$project, $bug]) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
