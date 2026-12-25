<x-layout>
    <h1>{{ $project->key }} — Report Bug</h1>

    <div class="card">
        <h3>Notification preview</h3>
        <p class="hint">Pick a severity and related item to see who will be notified when the report is saved.</p>
        <form method="GET" action="{{ route('bugs.create', $project) }}">
            <div class="form-group" style="display:inline-block; min-width:200px;">
                <label for="preview_severity">Severity</label>
                <select id="preview_severity" name="preview_severity">
                    @foreach (\App\Enums\BugSeverity::cases() as $severity)
                        <option value="{{ $severity->value }}" {{ old('preview_severity') === $severity->value ? 'selected' : '' }}>
                            {{ $severity->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="display:inline-block; min-width:260px;">
                <label for="preview_related_item_id">Related item (optional)</label>
                <select id="preview_related_item_id" name="preview_related_item_id">
                    <option value="">None</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}">{{ $item->key }} — {{ $item->title }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Preview</button>
        </form>

        @if ($preview)
            <div style="margin-top:1rem; padding:0.75rem 1rem; background: #e5e7eb; border-radius: 0.375rem;">
                <strong>Will be notified:</strong>
                <ul style="margin:0.25rem 0 0; padding-left: 1.2rem;">
                    @foreach ($preview['notified'] as $recipient)
                        <li>{{ $recipient }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="card" style="margin-top:1rem;">
        <form method="POST" action="{{ route('bugs.store', $project) }}">
            @csrf
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label for="severity">Severity</label>
                <select id="severity" name="severity">
                    @foreach (\App\Enums\BugSeverity::cases() as $severity)
                        <option value="{{ $severity->value }}" {{ old('severity') === $severity->value ? 'selected' : '' }}>
                            {{ $severity->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="where_found">Where found</label>
                <select id="where_found" name="where_found">
                    @foreach (\App\Enums\BugWhereFound::cases() as $where)
                        <option value="{{ $where->value }}" {{ old('where_found') === $where->value ? 'selected' : '' }}>
                            {{ $where->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="related_item_id">Related item (optional)</label>
                <select id="related_item_id" name="related_item_id">
                    <option value="">None</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" {{ old('related_item_id') === $item->id ? 'selected' : '' }}>
                            {{ $item->key }} — {{ $item->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="steps">Steps to reproduce</label>
                <textarea id="steps" name="steps" rows="4">{{ old('steps') }}</textarea>
            </div>
            <div class="form-group">
                <label for="expected_result">Expected result</label>
                <textarea id="expected_result" name="expected_result" rows="3">{{ old('expected_result') }}</textarea>
            </div>
            <div class="form-group">
                <label for="actual_result">Actual result</label>
                <textarea id="actual_result" name="actual_result" rows="3">{{ old('actual_result') }}</textarea>
            </div>
            <button type="submit" class="btn">Report Bug</button>
        </form>
    </div>

    <div class="actions">
        <a href="{{ route('bugs.index', $project) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
