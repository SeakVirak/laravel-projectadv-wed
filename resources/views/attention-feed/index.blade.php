<x-layout>
    <h1>Attention Feed</h1>
    <p class="hint">Items blocked over 3 working days, board columns over their WIP limit, and open S1 bugs across your projects.</p>

    @if (count($warnings))
        <div class="card">
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Severity</th>
                        <th>Warning</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($warnings as $warning)
                        <tr>
                            <td>
                                <span class="badge badge-severity-{{ $warning['severity'] }}">
                                    {{ ucfirst($warning['severity']) }}
                                </span>
                            </td>
                            <td><strong>{{ $warning['label'] }}</strong></td>
                            <td>{{ $warning['message'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    @else
        <p class="empty">All clear — no items need your attention right now.</p>
    @endif
</x-layout>
