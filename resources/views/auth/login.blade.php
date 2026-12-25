<x-layout>
    <h1>Log in</h1>
    <div class="card">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Log in</button>
        </form>
        <p class="hint">Demo credentials are seeded: one user per role (Admin, PM, Product Owner, Developer, QA).</p>
    </div>
</x-layout>
