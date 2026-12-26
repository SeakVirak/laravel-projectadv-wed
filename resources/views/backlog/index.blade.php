<x-layout>
    <h1>{{ $project->key }} — Backlog</h1>
    <x-project-nav :project="$project" />

    <div class="actions">
        @if (auth()->user()->can('create', App\Models\BacklogItem::class))
            <a href="{{ route('backlog.create', $project) }}" class="btn">+ New Item</a>
        @endif
    </div>

    <div class="card">
        @if ($items->count())
            <form id="reorder-form" method="POST" action="{{ route('backlog.reorder', $project) }}">
                @csrf
                <input type="hidden" name="order" id="order-input">
                <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px;">⋮⋮</th>
                            <th class="col-key">Key</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Priority</th>
                            <th>Points</th>
                            <th>Assignee</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="backlog-sortable">
                        @foreach ($items as $item)
                            <tr data-id="{{ $item->id }}" style="cursor: grab;">
                                <td>⋮⋮</td>
                                <td><strong>{{ $item->key }}</strong></td>
                                <td>{{ $item->title }}</td>
                                <td><span class="badge" style="background: #e5e7eb; color: #374151;">{{ $item->type->label() }}</span></td>
                                <td><span class="badge">{{ $item->priority->label() }}</span></td>
                                <td>{{ $item->story_points }}</td>
                                <td>{{ optional($item->assignee)->name ?? '—' }}</td>
                                <td class="col-actions">
                                    <a href="{{ route('backlog.show', [$project, $item]) }}" class="btn btn-sm">View</a>
                                    @if (auth()->user()->can('update', $item))
                                        <a href="{{ route('backlog.edit', [$project, $item]) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </form>

            <p class="hint">Drag rows to reorder. The order is saved automatically.</p>

            <script>
                const tbody = document.getElementById('backlog-sortable');
                let draggedRow = null;

                tbody.addEventListener('dragstart', (e) => {
                    draggedRow = e.target.closest('tr');
                    draggedRow.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                });

                tbody.addEventListener('dragend', () => {
                    draggedRow.classList.remove('dragging');
                    draggedRow = null;
                    saveOrder();
                });

                tbody.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    const afterElement = getDragAfterElement(tbody, e.clientY);
                    if (afterElement == null) {
                        tbody.appendChild(draggedRow);
                    } else {
                        tbody.insertBefore(draggedRow, afterElement);
                    }
                });

                function getDragAfterElement(container, y) {
                    const draggableElements = [...container.querySelectorAll('tr:not(.dragging)')];
                    return draggableElements.reduce((closest, child) => {
                        const box = child.getBoundingClientRect();
                        const offset = y - box.top - box.height / 2;
                        if (offset < 0 && offset > closest.offset) {
                            return { offset, element: child };
                        }
                        return closest;
                    }, { offset: Number.NEGATIVE_INFINITY }).element;
                }

                function saveOrder() {
                    const ids = [...tbody.querySelectorAll('tr')].map(tr => tr.dataset.id);
                    document.getElementById('order-input').value = JSON.stringify(ids);
                    document.getElementById('reorder-form').submit();
                }
            </script>
        @else
            <p class="empty">No backlog items yet.</p>
        @endif
    </div>
</x-layout>
