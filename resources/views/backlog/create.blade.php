<x-layout>
    <h1>{{ $project->key }} — New Item</h1>
    <div class="card">
        <form method="POST" action="{{ route('backlog.store', $project) }}">
            @csrf
            <div class="form-group">
                <label for="key">Key <span class="hint">(suggested: {{ $nextKey }})</span></label>
                <input id="key" type="text" name="key" value="{{ old('key', $nextKey) }}" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="epic">{{ \App\Enums\ItemType::Epic->label() }}</option>
                    <option value="story">{{ \App\Enums\ItemType::Story->label() }}</option>
                    <option value="task">{{ \App\Enums\ItemType::Task->label() }}</option>
                    <option value="bug">{{ \App\Enums\ItemType::Bug->label() }}</option>
                </select>
            </div>
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label for="epic_id">Epic (optional)</label>
                <select id="epic_id" name="epic_id">
                    <option value="">None</option>
                    @foreach ($epics as $epic)
                        <option value="{{ $epic->id }}">{{ $epic->key }} — {{ $epic->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label for="acceptance_criteria">Acceptance criteria</label>
                <textarea id="acceptance_criteria" name="acceptance_criteria" rows="3">{{ old('acceptance_criteria') }}</textarea>
            </div>
            <div class="form-group">
                <label for="story_points">Story points</label>
                <input id="story_points" type="number" name="story_points" value="{{ old('story_points', 0) }}" min="0">
            </div>
            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <option value="low">{{ \App\Enums\ItemPriority::Low->label() }}</option>
                    <option value="medium">{{ \App\Enums\ItemPriority::Medium->label() }}</option>
                    <option value="high">{{ \App\Enums\ItemPriority::High->label() }}</option>
                    <option value="critical">{{ \App\Enums\ItemPriority::Critical->label() }}</option>
                </select>
            </div>
            <div class="form-group">
                <label for="assignee_id">Assignee</label>
                <select id="assignee_id" name="assignee_id">
                    <option value="">Unassigned</option>
                    @foreach ($project->users as $member)
                        <option value="{{ $member->id }}">{{ $member->name }} — <span class="role-badge">{{ $member->role->label() }}</span></option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Create Item</button>
        </form>
    </div>
    <div class="actions">
        <a href="{{ route('backlog.index', $project) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
