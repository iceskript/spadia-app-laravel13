<x-guest-layout>
    <div class="mb-8">
        <h1 class="login-title text-4xl font-bold leading-none tracking-[-0.04em] text-slate-950 sm:text-5xl">Pulihkan akses</h1>
        <p class="mt-3 max-w-[34ch] text-sm font-medium leading-6 text-slate-500">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" class="font-semibold text-slate-700" :value="__('Email')" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-700" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4 pt-2">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-500 underline-offset-4 hover:text-blue-700 hover:underline">Kembali ke login</a>
            <x-primary-button class="min-h-10 rounded-lg bg-blue-800 px-5 text-sm font-semibold shadow-sm hover:bg-blue-900">
                Kirim tautan
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
