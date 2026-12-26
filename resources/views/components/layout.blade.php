<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SprintLab') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* SprintLab design system — colors/spacing from app.css tokens */
        * { box-sizing: border-box; }
        body { margin: 0; }

        .container { max-width: 900px; margin: 0 auto; padding: 0 1.5rem; }
        @media (max-width: 639px) {
            .container { padding: 0 1rem; }
        }

        .card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-card); padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1rem; }
        .card--flat { background: transparent; border: none; box-shadow: none; padding: 1rem 1.25rem; margin-bottom: 0; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        .card-project { display: flex; align-items: baseline; gap: 0.5rem; margin-bottom: 0.5rem; }
        .card-key { font-size: 0.75rem; font-weight: 700; color: var(--color-primary); background: #eef2ff; padding: 0.15rem 0.5rem; border-radius: 0.375rem; }
        .card-project a { color: var(--color-text); font-weight: 600; text-decoration: none; }
        .card-project a:hover { color: var(--color-primary); text-decoration: underline; }
        .card-actions { display: flex; gap: 0.5rem; align-items: center; margin-top: 0.75rem; flex-wrap: wrap; }
        .empty-state { text-align: center; padding: 2rem 1rem; color: var(--color-muted); }
        h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 0.5rem; color: var(--color-text); }
        h2 { font-size: 1.25rem; font-weight: 600; margin: 0 0 0.75rem; color: var(--color-text); }
        p { margin: 0 0 0.75rem; color: var(--color-muted); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.6rem 0.5rem; border-bottom: 1px solid var(--color-border); }
        th { background: #f9fafb; font-weight: 600; color: var(--color-muted); font-size: 0.85rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; background: var(--color-primary); color: #fff; padding: 0.5rem 1rem; border-radius: var(--radius-button); text-decoration: none; font-size: 0.9rem; font-weight: 500; border: none; cursor: pointer; }
        .btn:hover { filter: brightness(0.92); }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8rem; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { filter: brightness(0.85); }
        .form-group { margin-bottom: 0.85rem; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--color-text); }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-input); font-size: 0.95rem; background: var(--color-surface); color: var(--color-text);
        }
        input[type="checkbox"], input[type="radio"] { margin-right: 0.4rem; }
        .checkbox-inline label { font-weight: normal; display: flex; align-items: center; font-size: 0.9rem; }
        .flash { padding: 0.75rem 1rem; border-radius: var(--radius-input); margin-bottom: 1rem; font-size: 0.95rem; border: 1px solid transparent; }
        .flash-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        ul.errors { margin: 0.3rem 0 0; padding-left: 1.2rem; color: #991b1b; font-size: 0.9rem; }
        .badge { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .badge-draft { background: #e5e7eb; color: #374151; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-sprint-planned { background: #e5e7eb; color: #374151; }
        .badge-sprint-active { background: #dcfce7; color: #166534; }
        .badge-sprint-completed { background: #9ca3af; color: #111827; }
        .badge-severity-s1 { background: #fee2e2; color: #991b1b; }
        .badge-severity-s2 { background: #fed7aa; color: #9a3412; }
        .badge-severity-s3 { background: #fef3c7; color: #92400e; }
        .badge-severity-s4 { background: #d1fae5; color: #065f46; }
        .badge-criticality-high { background: #fecaca; color: #991b1b; }
        .badge-criticality-medium { background: #fed7aa; color: #9a3412; }
        .badge-criticality-low { background: #d1fae5; color: #065f46; }
        .hint { font-size: 0.82rem; color: var(--color-muted); margin-top: 0.2rem; }
        .actions { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        .empty { color: var(--color-muted); font-style: italic; }
        .col-key { width: 120px; }
        .col-actions { width: 220px; }

        .table-wrap { overflow-x: auto; margin-bottom: 1rem; }
        @media (max-width: 639px) {
            .table-wrap table { font-size: 0.85rem; }
            .table-wrap th, .table-wrap td { white-space: nowrap; padding: 0.5rem 0.4rem; }
        }

        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { margin: 0 0 0.25rem; }
        .subtitle { color: var(--color-muted); font-size: 0.95rem; }

        /* Keyboard focus */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--color-primary);
            outline-offset: 2px;
        }

        /* Topbar */
        .topbar { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1.5rem; border-bottom: 1px solid var(--color-border); background: var(--color-surface); }
        .brand { font-weight: 700; font-size: 1.1rem; color: var(--color-text); text-decoration: none; }

        /* Page shell: sidebar + content */
        .app-shell { display: flex; min-height: 100vh; }
        .app { flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .app main { flex: 1; padding: 1.5rem 0; overflow-y: auto; }

        /* Sidebar — desktop: full-height 260px left column */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            border-right: 1px solid var(--color-border);
            background: var(--color-surface);
            height: 100vh;
            overflow-y: auto;
            position: sticky;
            top: 0;
        }
        .sidebar-brand { padding: 1rem; font-weight: 700; font-size: 1.1rem; color: var(--color-text); text-decoration: none; display: block; border-bottom: 1px solid var(--color-border); margin-bottom: 0.5rem; }

        .sidebar-section { padding: 0 1rem 0.75rem 1rem; }
        .sidebar-caption { display: block; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; color: var(--color-muted); margin-bottom: 0.5rem; }

        .sidebar-list { list-style: none; margin: 0; padding: 0 0 1.5rem 0; }
        .sidebar-link { display: flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1rem; color: var(--color-muted); text-decoration: none; font-size: 0.95rem; border-radius: var(--radius-input); margin: 0 0.5rem; }
        .sidebar-link:hover { background: #f1f5f9; color: var(--color-text); }
        .sidebar-link:focus-visible { outline: 2px solid var(--color-primary); outline-offset: 2px; background: #f1f5f9; }
        .sidebar-link.active { background: #eef2ff; color: var(--color-primary); }
        .sidebar-link.active .sidebar-icon { stroke: var(--color-primary); }
        .sidebar-icon { width: 16px; height: 16px; flex-shrink: 0; stroke: currentColor; stroke-width: 1.6; fill: none; }

        /* Bottom of sidebar: user name, role badge, logout */
        .sidebar-footer { padding: 1rem; border-top: 1px solid var(--color-border); margin-top: auto; }
        .sidebar-user { margin-bottom: 0.75rem; }
        .sidebar-name { display: block; font-weight: 600; color: var(--color-text); font-size: 0.95rem; text-decoration: none; }
        .sidebar-name:hover { text-decoration: underline; }
        .sidebar-role { display: block; font-size: 0.75rem; color: var(--color-muted); margin-bottom: 0.5rem; }
        .sidebar-logout { display: block; padding: 0.5rem 1rem; color: var(--color-muted); text-decoration: none; font-size: 0.9rem; border-radius: var(--radius-input); width: 100%; text-align: left; }
        .sidebar-logout:hover { background: #f1f5f9; color: var(--color-text); text-decoration: underline; }

        /* Mobile menu */
        .menu-toggle { display: none; align-items: center; justify-content: center; width: 34px; height: 34px; margin-right: 0.5rem; border: 1px solid var(--color-border); background: var(--color-surface); border-radius: var(--radius-input); cursor: pointer; color: var(--color-text); }
        .menu-toggle svg { width: 18px; height: 18px; }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.3); z-index: 40; }

        @media (max-width: 639px) {
            .app-shell { flex-direction: column; position: relative; }
            .menu-toggle { display: inline-flex; }
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 260px;
                transform: translatex(-100%);
                transition: transform 0.25s ease;
                z-index: 50;
            }
            .nav-open .sidebar { transform: translatex(0); }
            .nav-open .sidebar-backdrop { display: block; }
            .nav-open { overflow: hidden; }
        }
    </style>
</head>
<body class="min-h-screen bg-bg text-text antialiased">
    @auth
        <div class="app-shell">
            <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false" id="menuToggle">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

            <nav class="sidebar" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">{{ config('app.name', 'SprintLab') }}</a>

                <div class="sidebar-section">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">
                        <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('projects.*') ? 'page' : 'false' }}">
                        <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2zM3 7a2 2 0 012-2h2l2 2h10M3 7l2 2m2-2 2 2m2 2 2 2M5 10a2 2 0 012-2h2M5 10l2 2m-2-2 2 2m2-2l2 2"/></svg>
                        Projects
                    </a>

                    @php
                        $hasProject = (bool) $currentProject;
                    @endphp

                    @if ($currentProject)
                        <div class="sidebar-section">
                            <span class="sidebar-caption">Current project</span>
                            <a href="{{ route('projects.show', $currentProject) }}" class="sidebar-link {{ request()->routeIs('projects.show') ? 'active' : '' }}" aria-current="{{ request()->routeIs('projects.show') ? 'page' : 'false' }}">
                                <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h8a1 1 0 011 1v5m-4-5h4"/></svg>
                                {{ $currentProject->name }}
                            </a>
                        </div>
                    @else
                        <div class="sidebar-section">
                            <span class="sidebar-caption">No project selected</span>
                        </div>
                    @endif

                    <div class="sidebar-section">
                        <span class="sidebar-caption">Project</span>
                            <a href="{{ $hasProject ? route('backlog.index', $currentProject) : route('projects.index', ['select_project' => 1]) }}" class="sidebar-link {{ request()->routeIs('backlog.*') ? 'active' : '' }}">
                                <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h9m-9 4h3m-3 0l-3-9M9 5l3 3m-3 3l3 3"/></svg>
                                Backlog
                            </a>
                            <a href="{{ $hasProject ? route('board.index', $currentProject) : route('projects.index', ['select_project' => 1]) }}" class="sidebar-link {{ request()->routeIs('board.index') ? 'active' : '' }}">
                                <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2zM3 7a2 2 0 012-2h2l2 2h10M3 7l2 2m2-2 2 2m2 2 2 2M5 10a2 2 0 012-2h2M5 10l2 2m-2-2 2 2m2-2l2 2"/></svg>
                                Board
                            </a>
                            <a href="{{ $hasProject ? route('sprints.index', $currentProject) : route('projects.index', ['select_project' => 1]) }}" class="sidebar-link {{ request()->routeIs('sprints.*') ? 'active' : '' }}">
                                <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 7V3m8 4V3m8 4V3m-9 8H5m6 0H7m13 0h-2M5 7h18M5 7a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2H7a2 2 0 01-2-2V7z"/></svg>
                                Sprints
                            </a>
                            <a href="{{ $hasProject ? route('bugs.index', $currentProject) : route('projects.index', ['select_project' => 1]) }}" class="sidebar-link {{ request()->routeIs('bugs.*') ? 'active' : '' }}">
                                <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 9h.01M15 11h.01M21 12a6 6 0 01-6 6 6 6 0 01-6-6 6 6 0 016-6 6 6 0 016 6zM9 16c2 0 3.5 1 3.5 2.5S12 21 10 21c-1.5 0-2.5-1-2.5-2.5S11.5 16 9 16z"/></svg>
                                Bug Reports
                            </a>
                        </div>

                    <a href="{{ route('attention-feed.index') }}" class="sidebar-link {{ request()->routeIs('attention-feed.index') ? 'active' : '' }}" aria-current="{{ request()->routeIs('attention-feed.index') ? 'page' : 'false' }}">
                        <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13 7V3M13 7h.01M13 16h.01M13 16V19M12 12.5V17M12 12.5h.01M12 12.5V8M12 8h.01"/></svg>
                        Attention Feed
                    </a>
                </div>

                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <span class="sidebar-name">{{ auth()->user()->name }}</span>
                        <span class="sidebar-role">{{ auth()->user()->role->label() }}</span>
                    </div>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-logout">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </nav>

            <div class="app">
                <header class="topbar">
                    <a href="{{ route('dashboard') }}" class="brand">{{ config('app.name', 'SprintLab') }}</a>
                </header>

                <main>
                    <div class="container">
                        @if (session('success'))
                            <div class="flash flash-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="flash flash-error">{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="flash flash-error">
                                <strong>Please fix the following errors:</strong>
                                <ul class="errors">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <script>
            (function () {
                var toggle = document.getElementById('menuToggle');
                var backdrop = document.getElementById('sidebarBackdrop');
                var open = false;
                function set(value) {
                    open = value;
                    document.body.classList.toggle('nav-open', value);
                    toggle.setAttribute('aria-expanded', value ? 'true' : 'false');
                }
                toggle.addEventListener('click', function () { set(!open); });
                backdrop.addEventListener('click', function () { set(false); });
            })();
        </script>
    @else
        <div class="container" style="padding-top: 2rem;">
            <a href="{{ route('login') }}" class="btn">Log in</a>
        </div>
    @endauth
</body>
</html>
