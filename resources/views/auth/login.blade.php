<x-guest-layout>
    <!-- Backend errors / flash -->
    @if (session('error'))
        <div class="mb-4 p-3 rounded-[8px] bg-red-50 border border-red-200 text-red-800 text-sm">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-[8px] bg-red-50 border border-red-200 text-red-800 text-sm">
            <strong>Please fix the following errors:</strong>
            <ul class="mt-1 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-10 h-10 rounded-[16px] bg-primary text-white mb-3">
            <span class="text-sm font-bold">S</span>
        </div>
        <h2 class="text-xl font-bold text-text">Log in</h2>
        <p class="mt-1 text-sm text-muted">{{ config('app.name', 'SprintLab') }} · Sign in to your account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-text mb-1">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="w-full px-3 py-2 rounded-[8px] border border-border bg-surface text-text focus:ring-2 focus:ring-primary focus:border-primary outline-none transition"
                   placeholder="you@example.com" required autocomplete="username">
        </div>

        <div class="relative">
            <label for="password" class="block text-sm font-medium text-text mb-1">Password</label>
            <input id="password" type="password" name="password"
                   class="w-full px-3 py-2 rounded-[8px] border border-border bg-surface text-text focus:ring-2 focus:ring-primary focus:border-primary outline-none transition"
                   required autocomplete="current-password">
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember" type="checkbox" name="remember"
                       class="rounded-[8px] border-border text-primary focus:ring-primary">
                <label for="remember" class="ml-2 text-sm text-muted">Remember me</label>
            </div>
            <div class="text-right">
                <a href="{{ route('login') }}" class="text-sm text-primary hover:underline">Forgot password?</a>
            </div>
        </div>

        <button type="submit"
                class="w-full flex justify-center py-2.5 rounded-[8px] border border-transparent bg-primary text-white font-medium text-sm hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-70">
            Sign in
        </button>
    </form>

    <!-- Demo quick-login buttons (local environment only — prefills credentials, no backend change) -->
    @if (app()->environment('local'))
        <div class="mt-6 border-t border-border pt-6">
            <p class="text-xs font-medium text-muted uppercase tracking-wider mb-3">Quick demo (local)</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" class="py-2 rounded-[8px] border border-border bg-surface text-text text-xs font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary"
                        onclick="fillDemo('admin@example.com', 'password')">
                    Admin
                </button>
                <button type="button" class="py-2 rounded-[8px] border border-border bg-surface text-text text-xs font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary"
                        onclick="fillDemo('pm@example.com', 'password')">
                    PM
                </button>
                <button type="button" class="py-2 rounded-[8px] border border-border bg-surface text-text text-xs font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary"
                        onclick="fillDemo('developer@example.com', 'password')">
                    Developer
                </button>
            </div>
        </div>
    @endif

    <div class="mt-6 text-center">
        <p class="text-xs text-muted">Need an account? Contact your administrator.</p>
    </div>
</x-guest-layout>

<script>
    function fillDemo(email, password) {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        if (emailInput) { emailInput.value = email; emailInput.dispatchEvent(new Event('input', { bubbles: true })); }
        if (passwordInput) { passwordInput.value = password; passwordInput.dispatchEvent(new Event('input', { bubbles: true })); }
    }
</script>
