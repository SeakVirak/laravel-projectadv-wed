<x-layout>
    <h1>{{ $backlogItem->key }} — Edit</h1>
    <div class="card">
        <form method="POST" action="{{ route('backlog.update', [$project, $backlogItem]) }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="key">Key</label>
                <input id="key" type="text" name="key" value="{{ old('key', $backlogItem->key) }}" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="epic" {{ old('type', $backlogItem->type->value) === 'epic' ? 'selected' : '' }}>Epic</option>
                    <option value="story" {{ old('type', $backlogItem->type->value) === 'story' ? 'selected' : '' }}>Story</option>
                    <option value="task" {{ old('type', $backlogItem->type->value) === 'task' ? 'selected' : '' }}>Task</option>
                    <option value="bug" {{ old('type', $backlogItem->type->value) === 'bug' ? 'selected' : '' }}>Bug</option>
                </select>
            </div>
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $backlogItem->title) }}" required>
            </div>
            <div class="form-group">
                <label for="epic_id">Epic (optional)</label>
                <select id="epic_id" name="epic_id">
                    <option value="">None</option>
                    @foreach ($epics as $epic)
                        <option value="{{ $epic->id }}" {{ old('epic_id', $backlogItem->epic_id) == $epic->id ? 'selected' : '' }}>{{ $epic->key }} — {{ $epic->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $backlogItem->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="acceptance_criteria">Acceptance criteria</label>
                <textarea id="acceptance_criteria" name="acceptance_criteria" rows="3">{{ old('acceptance_criteria', $backlogItem->acceptance_criteria) }}</textarea>
            </div>
            <div class="form-group">
                <label for="story_points">Story points</label>
                <input id="story_points" type="number" name="story_points" value="{{ old('story_points', $backlogItem->story_points) }}" min="0">
            </div>
            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <option value="low" {{ old('priority', $backlogItem->priority->value) === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', $backlogItem->priority->value) === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority', $backlogItem->priority->value) === 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ old('priority', $backlogItem->priority->value) === 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="todo" {{ old('status', $backlogItem->status->value) === 'todo' ? 'selected' : '' }}>To do</option>
                    <option value="in_progress" {{ old('status', $backlogItem->status->value) === 'in_progress' ? 'selected' : '' }}>In progress</option>
                    <option value="review" {{ old('status', $backlogItem->status->value) === 'review' ? 'selected' : '' }}>Review</option>
                    <option value="done" {{ old('status', $backlogItem->status->value) === 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>
            <div class="form-group">
                <label for="assignee_id">Assignee</label>
                <select id="assignee_id" name="assignee_id">
                    <option value="">Unassigned</option>
                    @foreach ($project->users as $member)
                        <option value="{{ $member->id }}" {{ old('assignee_id', $backlogItem->assignee_id) == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Update Item</button>
        </form>
    </div>
    <div class="actions">
        <a href="{{ route('backlog.show', [$project, $backlogItem]) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
