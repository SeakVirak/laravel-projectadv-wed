<x-layout>
    <h1>Edit {{ $project->key }}</h1>
    <div class="card">
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="key">Project key</label>
                <input id="key" type="text" name="key" value="{{ old('key', $project->key) }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $project->name) }}" required>
            </div>
            <div class="form-group">
                <label for="objective">Objective</label>
                <textarea id="objective" name="objective" rows="3">{{ old('objective', $project->objective) }}</textarea>
            </div>
            <div class="form-group">
                <label for="team_size">Team size</label>
                <input id="team_size" type="number" name="team_size" value="{{ old('team_size', $project->team_size) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="duration_weeks">Duration (weeks)</label>
                <input id="duration_weeks" type="number" name="duration_weeks" value="{{ old('duration_weeks', $project->duration_weeks) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="criticality">Criticality</label>
                <select id="criticality" name="criticality">
                    <option value="low" {{ old('criticality', $project->criticality->value) === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('criticality', $project->criticality->value) === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('criticality', $project->criticality->value) === 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>
            <div class="form-group checkbox-inline">
                <label>
                    <input type="checkbox" name="external_customer" value="1" {{ old('external_customer', $project->external_customer) ? 'checked' : '' }}>
                    External customer
                </label>
            </div>
            <div class="form-group checkbox-inline">
                <label>
                    <input type="checkbox" name="contract" value="1" {{ old('contract', $project->contract) ? 'checked' : '' }}>
                    Contract
                </label>
            </div>
            <div class="form-group">
                <label for="profile">Profile</label>
                <select id="profile" name="profile">
                    <option value="formal" {{ old('profile', $project->profile->value) === 'formal' ? 'selected' : '' }}>Formal</option>
                    <option value="lite" {{ old('profile', $project->profile->value) === 'lite' ? 'selected' : '' }}>Lite</option>
                    <option value="standard" {{ old('profile', $project->profile->value) === 'standard' ? 'selected' : '' }}>Standard</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft" {{ old('status', $project->status->value) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ old('status', $project->status->value) === 'active' ? 'selected' : '' }}>Active</option>
                </select>
            </div>
            <button type="submit" class="btn">Update Project</button>
        </form>
    </div>
    <div class="actions">
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
