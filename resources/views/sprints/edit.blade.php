<x-layout>
    <h1>{{ $project->key }} — Edit Sprint</h1>

    <div class="card">
        <form method="POST" action="{{ route('sprints.update', [$project, $sprint]) }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $sprint->name) }}" required>
            </div>
            <div class="form-group">
                <label for="goal">Goal</label>
                <textarea id="goal" name="goal" rows="3">{{ old('goal', $sprint->goal) }}</textarea>
            </div>
            <div class="form-group">
                <label for="start_date">Start date</label>
                <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $sprint->start_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label for="end_date">End date</label>
                <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $sprint->end_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label for="state">State</label>
                <select id="state" name="state">
                    @foreach (\App\Enums\SprintState::cases() as $state)
                        <option value="{{ $state->value }}" {{ old('state', $sprint->state->value) === $state->value ? 'selected' : '' }}>
                            {{ $state->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Update Sprint</button>
        </form>
    </div>

    <div class="actions">
        <a href="{{ route('sprints.show', [$project, $sprint]) }}" class="btn btn-secondary">Cancel</a>
    </div>
</x-layout>
