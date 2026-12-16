<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">Kata sandi</h2>
        <p class="mt-1 text-sm text-slate-600">Untuk mengubah kata sandi, kirim tautan aman ke email akun Anda.</p>
    </header>

    <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <p class="text-sm text-slate-700">Tautan perubahan akan dikirim ke <span class="font-medium">{{ $user->email }}</span>. Anda perlu membuka tautan tersebut sebelum membuat kata sandi baru.</p>
    </div>

    <form method="post" action="{{ route('profile.password-reset-link') }}" class="mt-5">
        @csrf
        <button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 bg-white px-5 text-sm font-medium text-slate-800 transition-colors hover:bg-slate-100">Kirim tautan ubah kata sandi</button>
    </form>

    @if (session('status') === 'password-reset-link-sent')
        <p class="mt-3 text-sm font-medium text-emerald-700" role="status">Tautan ubah kata sandi sudah dikirim. Periksa email Anda.</p>
    @endif
    @if (session('password-reset-error'))
        <p class="mt-3 text-sm font-medium text-rose-700" role="alert">{{ session('password-reset-error') }}</p>
    @endif
</section>
