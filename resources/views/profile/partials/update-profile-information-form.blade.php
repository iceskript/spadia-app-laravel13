<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">Informasi profil</h2>
        <p class="mt-1 text-sm text-slate-600">Perbarui nama, email, dan foto profil akun Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="flex items-center gap-4">
            @if ($user->avatar_path)
                <img src="{{ route('profile.photo') }}" alt="Foto profil {{ $user->nama }}" class="h-16 w-16 rounded-full object-cover ring-1 ring-slate-200">
            @else
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-xl font-semibold text-slate-700" aria-hidden="true">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>
            @endif
            <div class="min-w-0">
                <label for="avatar" class="block text-sm font-medium text-slate-800">Foto profil</label>
                <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:text-sm file:font-medium file:text-slate-800 hover:file:bg-slate-200">
                <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div>
            <x-input-label for="nama" :value="__('Nama')" />
            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $user->nama)" required autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-amber-800">Email belum terverifikasi.
                    <button form="send-verification" class="font-medium underline decoration-amber-500 underline-offset-2 hover:text-amber-950">Kirim ulang tautan verifikasi</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-emerald-700">Tautan verifikasi sudah dikirim.</p>
                @endif
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-700">Simpan profil</button>
            @if (session('status') === 'profile-updated')
                <p class="text-sm font-medium text-emerald-700" role="status">Perubahan profil tersimpan.</p>
            @endif
        </div>
    </form>
</section>
