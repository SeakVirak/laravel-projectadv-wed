<x-layout>
    <h1>New Project</h1>
    <div class="card">
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            <div class="form-group">
                <label for="key">Project key <span class="hint">(e.g. TMP)</span></label>
                <input id="key" type="text" name="key" value="{{ old('key') }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="objective">Objective</label>
                <textarea id="objective" name="objective" rows="3">{{ old('objective') }}</textarea>
            </div>
            <div class="form-group">
                <label for="team_size">Team size</label>
                <input id="team_size" type="number" name="team_size" value="{{ old('team_size', 5) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="duration_weeks">Duration (weeks)</label>
                <input id="duration_weeks" type="number" name="duration_weeks" value="{{ old('duration_weeks', 8) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="criticality">Criticality</label>
                <select id="criticality" name="criticality">
                    <option value="low" {{ old('criticality', 'low') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('criticality') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('criticality') === 'high' ? 'selected' : '' }}>High</option>
                </select>
                <p class="hint">High criticality suggests a Formal profile.</p>
            </div>
            <div class="form-group checkbox-inline">
                <label>
                    <input type="checkbox" name="external_customer" value="1" {{ old('external_customer') ? 'checked' : '' }}>
                    External customer
                </label>
            </div>
            <div class="form-group checkbox-inline">
                <label>
                    <input type="checkbox" name="contract" value="1" {{ old('contract') ? 'checked' : '' }}>
                    Contract
                </label>
            </div>
            <div class="form-group">
                <label>Suggested profile</label>
                <span id="suggested-profile" class="badge" style="background:#e5e7eb;color:#374151;">—</span>
                <p class="hint">External customer / contract / high criticality → Formal. Otherwise small &amp; short → Lite, else Standard.</p>
            </div>
            <button type="submit" class="btn">Create Project</button>
        </form>
    </div>
</x-layout>
