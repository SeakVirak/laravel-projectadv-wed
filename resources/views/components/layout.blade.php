<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SprintLab') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* SprintLab design system — component layer (colors/spacing from app.css tokens) */
        * { box-sizing: border-box; }
        body { margin: 0; }
        .container { max-width: 900px; margin: 0 auto; padding: 0 1.5rem; }
        .card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-card); padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1rem; }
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

        /* Navigation — SprintLab design system */
        .topbar { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1.5rem; border-bottom: 1px solid var(--color-border); background: var(--color-surface); }
        .brand { font-weight: 700; font-size: 1.1rem; color: var(--color-text); text-decoration: none; }
        .role-badge { background: #e5e7eb; color: #374151; padding: 0.15rem 0.6rem; border-radius: 999px; font-size: 0.8rem; margin-left: auto; }
        .logout { color: var(--color-muted); text-decoration: none; font-size: 0.9rem; }
        .logout:hover { color: var(--color-text); text-decoration: underline; }

        .app { display: flex; flex-direction: column; min-height: 100vh; }
        .app main { flex: 1; padding: 1.5rem 0; }

        .sidebar { width: 220px; flex-shrink: 0; border-right: 1px solid var(--color-border); background: var(--color-surface); }
        .sidebar-list { list-style: none; margin: 0; padding: 0; }
        .sidebar-link { display: block; padding: 0.625rem 1rem; color: var(--color-muted); text-decoration: none; font-size: 0.95rem; }
        .sidebar-link:hover { background: #f1f5f9; color: var(--color-text); }
        .sidebar-link.active { background: #eef2ff; color: var(--color-primary); border-left: 3px solid var(--color-primary); }

        .project-nav { margin-bottom: 1rem; border-bottom: 1px solid var(--color-border); }
        .project-nav .tabs { display: flex; gap: 0; list-style: none; margin: 0; padding: 0; }
        .project-nav .tab { display: block; padding: 0.5rem 1rem; color: var(--color-muted); text-decoration: none; font-size: 0.9rem; font-weight: 500; border-bottom: 2px solid transparent; }
        .project-nav .tab:hover { color: var(--color-text); background: #f1f5f9; }
        .project-nav .tab.active { color: var(--color-primary); border-bottom-color: var(--color-primary); background: #eef2ff; }
    </style>
</head>
<body class="min-h-screen bg-bg text-text antialiased">
    @auth
        <header class="topbar">
            <a href="{{ route('dashboard') }}" class="brand">{{ config('app.name', 'SprintLab') }}</a>
            <span class="role-badge">{{ auth()->user()->role->label() }}</span>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </header>

        <div class="app">
            <nav class="sidebar" aria-label="Main navigation">
                <ul class="sidebar-list">
                    <li><a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a></li>
                    <li><a href="{{ route('attention-feed.index') }}" class="sidebar-link {{ request()->routeIs('attention-feed.index') ? 'active' : '' }}">Attention Feed</a></li>
                </ul>
            </nav>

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
    @else
        <div class="container" style="padding-top: 2rem;">
            <a href="{{ route('login') }}" class="btn">Log in</a>
        </div>
    @endauth
</body>
</html>
