<nav class="project-nav" aria-label="{{ $project->key }} sections">
    <ul class="tabs">
        <li><a href="{{ route('backlog.index', $project) }}" class="tab {{ request()->routeIs('backlog.*') ? 'active' : '' }}">Backlog</a></li>
        <li><a href="{{ route('board.index', $project) }}" class="tab {{ request()->routeIs('board.index') ? 'active' : '' }}">Board</a></li>
        <li><a href="{{ route('sprints.index', $project) }}" class="tab {{ request()->routeIs('sprints.*') ? 'active' : '' }}">Sprints</a></li>
        <li><a href="{{ route('bugs.index', $project) }}" class="tab {{ request()->routeIs('bugs.*') ? 'active' : '' }}">Bug Reports</a></li>
    </ul>
</nav>
