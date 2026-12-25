<x-layout>
    <h1>{{ $project->key }} — New Sprint</h1>

    <div class="card">
        <form method="POST" action="{{ route('sprints.store', $project) }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="goal">Goal</label>
                <textarea id="goal" name="goal" rows="3">{{ old('goal') }}</textarea>
            </div>
            <div class="form-group">
                <label for="start_date">Start date</label>
                <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" required>
            </div>
            <div class="form-group">
                <label for="end_date">End date</label>
                <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" required>
            </div>
            <div class="form-group">
                <label for="state">Initial state</label>
                <select id="state" name="state">
                    <option value="planned">{{ \App\Enums\SprintState::Planned->label() }}</option>
                </select>
                <p class="hint">New sprints are created as Planned.</p>
            </div>
            <button type="submit" class="btn">Create Sprint</button>
        </form>
    </div>

    <div class="actions">
        <a href="{{ route('sprints.index', $project) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
