<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h1 class="login-title text-4xl font-bold leading-none tracking-[-0.04em] text-slate-950 sm:text-5xl">Masuk ke ruang kerja</h1>
        <p class="mt-3 max-w-[32ch] text-sm font-medium leading-6 text-slate-500">Akses dan kelola laporan perjalanan dinas Anda dengan lebih teratur.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" class="font-semibold text-slate-700" value="Email/Username" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700" type="text" name="email" :value="old('email')" placeholder="Masukkan email/username" required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" class="font-semibold text-slate-700" :value="__('Password')" />

            <div class="relative mt-2">
                <x-text-input id="password" class="block w-full rounded-lg border-slate-300 py-2.5 pe-12 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700"
                                type="password"
                                name="password"
                                placeholder="Masukkan password"
                                required autocomplete="current-password" enterkeyhint="done" />
                <button type="button" data-password-toggle data-target="password" aria-pressed="false" aria-label="Tampilkan password" class="absolute inset-y-0 end-0 inline-flex w-11 items-center justify-center rounded-e-lg text-slate-400 transition-colors hover:text-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-inset">
                    <svg data-password-eye-closed aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <svg data-password-eye-open aria-hidden="true" hidden class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a18.7 18.7 0 0 1-3.1 3.8M6.1 6.1C3.8 7.6 2.5 12 2.5 12S6 19 12 19c1 0 2-.2 2.8-.5"/></svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm font-medium text-slate-500 underline-offset-4 hover:text-blue-700 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 min-h-10 rounded-lg bg-blue-800 px-7 text-sm font-semibold shadow-sm hover:bg-blue-900">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
