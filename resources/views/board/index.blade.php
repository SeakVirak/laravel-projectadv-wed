<x-layout>
    <h1>{{ $project->key }} — Board</h1>

    <div class="actions">
        <a href="{{ route('backlog.index', $project) }}" class="btn btn-secondary">Backlog</a>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <h2 style="margin-top: 0;">WIP limits</h2>
        <table>
            <thead>
                <tr><th>Column</th><th>Limit</th><th>Items</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach ($wipStatus as $column => $info)
                    <tr class="{{ $info['over'] ? 'bg-red-50' : '' }}">
                        <td>{{ $info['label'] }}</td>
                        <td>{{ $info['limit'] ?? '—' }}</td>
                        <td>{{ $info['count'] }}</td>
                        <td>
                            @if ($info['over'])
                                <span style="color: #991b1b; font-weight: 600;">Over limit</span>
                            @else
                                <span style="color: #166534;">OK</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        @foreach ($wipStatus as $column => $info)
            <div class="card" style="min-width: 240px; max-width: 300px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <strong>{{ $info['label'] }}</strong>
                    <span class="badge {{ $info['over'] ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $info['count'] }}/{{ $info['limit'] ?? '∞' }}
                    </span>
                </div>
                <div id="column-{{ $column }}" style="min-height: 100px;">
                    @foreach ($columns[$column] ?? [] as $item)
                        <div class="card-item" style="padding: 0.5rem; margin-bottom: 0.5rem; background: #fff; border: 1px solid #d1d5db; border-radius: 0.375rem;" draggable="true" data-id="{{ $item->id }}" data-status="{{ $item->status->value }}" data-move-url="{{ route('backlog.move', [$project, $item]) }}">
                            <div style="font-size: 0.85rem; font-weight: 600;">{{ $item->key }}</div>
                            <div style="font-size: 0.8rem; color: #4b5563;">{{ $item->title }}</div>
                            @if ($item->assignee)
                                <div style="font-size: 0.75rem; color: #6b7280;">{{ $item->assignee->name }}</div>
                            @endif
                            @if ($item->isBlocked())
                                <div style="font-size: 0.75rem; color: #991b1b; margin-top: 0.25rem;">⚠ Blocked</div>
                            @endif
                            <span class="badge" style="float: right;">{{ $item->priority->label() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('.card-item').forEach(card => {
            card.addEventListener('dragstart', (e) => {
                e.target.classList.add('dragging');
                e.dataTransfer.setData('text/plain', e.target.dataset.id);
                e.dataTransfer.effectAllowed = 'move';
            });
            card.addEventListener('dragend', () => {
                document.querySelectorAll('.card-item').forEach(c => c.classList.remove('dragging'));
            });
        });

        // Drop zones: the column divs with id="column-*"
        document.querySelectorAll('[id^="column-"]').forEach(zone => {
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                const dragging = document.querySelector('.card-item.dragging');
                if (dragging) zone.appendChild(dragging);
            });
            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                const itemId = e.dataTransfer.getData('text/plain');
                const newStatus = zone.id.replace('column-', '');
                const card = document.querySelector(`[data-id="${itemId}"]`);
                if (!card || card.dataset.status === newStatus) return;

                fetch(card.dataset.moveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new URLSearchParams({ status: newStatus }),
                }).then(async (r) => {
                    if (r.ok) {
                        location.reload();
                    } else {
                        const text = await r.text();
                        alert('Move failed: ' + text);
                    }
                });
            });
        });
    </script>
</x-layout>
