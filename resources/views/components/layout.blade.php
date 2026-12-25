<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; background: #f3f4f6; color: #111827; }
        .navbar { background: #1f2937; padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
        .navbar a { color: #e5e7eb; text-decoration: none; padding: 0.35rem 0.75rem; border-radius: 0.375rem; font-size: 0.95rem; }
        .navbar a:hover { background: #374151; }
        .navbar a.active { background: #4f46e5; color: #fff; }
        .brand { font-weight: 700; font-size: 1.1rem; color: #fff; margin-right: auto; text-decoration: none; }
        .role-badge { background: #374151; color: #e5e7eb; padding: 0.15rem 0.6rem; border-radius: 999px; font-size: 0.8rem; }
        .container { max-width: 900px; margin: 1.5rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 0.5rem; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 1rem; }
        h1 { font-size: 1.5rem; margin: 0 0 0.5rem; }
        h2 { font-size: 1.25rem; margin: 0 0 0.75rem; }
        p { margin: 0 0 0.75rem; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.6rem 0.5rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; color: #374151; font-size: 0.85rem; }
        .btn { display: inline-block; background: #4f46e5; color: #fff; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; font-size: 0.9rem; border: none; cursor: pointer; }
        .btn:hover { background: #4338ca; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8rem; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .form-group { margin-bottom: 0.85rem; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.3rem; color: #374151; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.95rem;
        }
        input[type="checkbox"], input[type="radio"] { margin-right: 0.4rem; }
        .checkbox-inline label { font-weight: normal; display: flex; align-items: center; font-size: 0.9rem; }
        .flash { padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; font-size: 0.95rem; }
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
        .hint { font-size: 0.82rem; color: #6b7280; margin-top: 0.2rem; }
        .actions { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        .empty { color: #6b7280; font-style: italic; }
        .col-key { width: 120px; }
        .col-actions { width: 220px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">{{ config('app.name') }}</a>
        @auth
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
            <span class="role-badge">{{ auth()->user()->role->label() }}</span>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>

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
</body>
</html>
