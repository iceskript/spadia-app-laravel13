@php $isEditing = $editing !== null; @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p class="text-sm font-medium text-slate-700">Administrasi pengguna</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">Manajemen akun</h2>
            <p class="mt-1 text-sm text-slate-500">Buat akun pegawai dan atur hak akses. Akun diarsipkan dengan menonaktifkannya.</p>
          </div>
          <button type="button" data-open-dialog="akun-dialog" class="inline-flex min-h-11 items-center rounded-lg bg-slate-900 px-4 text-sm font-medium text-white transition-colors hover:bg-slate-700">Tambah akun</button>
        </div>
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <form method="GET" class="mb-4 flex gap-2">
                <input type="hidden" name="jenis" value="{{ $section }}">
                <label for="q" class="sr-only">Cari akun</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIP" class="min-h-11 flex-1 rounded-xl border-slate-300 text-sm">
                <button class="min-h-11 rounded-xl border border-slate-300 px-5 text-sm font-semibold">Cari</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <caption class="sr-only">Daftar akun pengguna sistem</caption>
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama / NIP</th>
                            <th scope="col" class="px-4 py-3">Jabatan</th>
                            <th scope="col" class="px-4 py-3">Email</th>
                            <th scope="col" class="px-4 py-3">Role</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3"><p class="font-semibold">{{ $user->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ $user->nip ?: 'NIP belum diisi' }}</p></td>
                                <td class="px-4 py-3">{{ $user->jabatan ?: '—' }}</td>
                                <td class="px-4 py-3">{{ $user->email }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-800">{{ $user->role->value }}</span></td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.akun.edit', $user) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold">Ubah</a>
                                        @if ($user->is_active && $user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.akun.destroy', $user) }}" onsubmit="return confirm('Nonaktifkan akun ini?')">
                                                @csrf @method('DELETE')
                                                <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-50">Nonaktifkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada akun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </section>

        <dialog id="akun-dialog" aria-labelledby="akun-dialog-title" @if ($isEditing || $errors->any()) data-autoshow-dialog @endif class="travel-dialog m-auto w-[min(96vw,48rem)] max-w-none overflow-hidden rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
          <div class="max-h-[92dvh] overflow-y-auto p-5 sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <h3 id="akun-dialog-title" class="font-semibold text-slate-900">{{ $isEditing ? 'Ubah akun' : 'Tambah akun baru' }}</h3>
                <button type="button" data-close-dialog class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900" aria-label="Tutup form">×</button>
            </div>
            <form method="POST" aria-labelledby="akun-dialog-title" action="{{ $isEditing ? route('admin.akun.update', $editing) : route('admin.akun.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                @if ($isEditing) @method('PUT') @endif
                <div><label for="nama" class="mb-1 block text-sm font-medium">Nama</label><input id="nama" name="nama" required value="{{ old('nama', $editing?->nama) }}" autocomplete="name" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="nip" class="mb-1 block text-sm font-medium">NIP</label><input id="nip" name="nip" value="{{ old('nip', $editing?->nip) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="jabatan" class="mb-1 block text-sm font-medium">Jabatan</label><input id="jabatan" name="jabatan" value="{{ old('jabatan', $editing?->jabatan) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="email" class="mb-1 block text-sm font-medium">Email</label><input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email', $editing?->email) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div>
                    <label for="role" class="mb-1 block text-sm font-medium">Role</label>
                    @if ($isEditing && $editing->id === auth()->id())
                        <input type="hidden" name="role" value="{{ $editing->role->value }}">
                        <select id="role" disabled class="min-h-11 w-full rounded-xl border-slate-300 bg-slate-100 text-sm">
                            <option selected>{{ $editing->role->value }}</option>
                        </select>
                        <p class="mt-1 text-xs text-slate-500">ADMIN tidak dapat mengubah role akun sendiri.</p>
                    @else
                        <select id="role" name="role" required class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                            @foreach (\App\Enums\UserRole::cases() as $role)
                                <option value="{{ $role->value }}" @selected(old('role', $editing?->role->value ?? 'USER') === $role->value)>{{ $role->value }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">{{ $isEditing ? 'Password baru (opsional)' : 'Password awal' }}</label>
                    <input id="password" name="password" type="password" {{ $isEditing ? '' : 'required' }} minlength="8" autocomplete="new-password" class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter{{ $isEditing ? '; kosongkan jika tidak ingin mengganti' : '' }}.</p>
                </div>
                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" class="min-h-11 rounded-lg bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-700">{{ $isEditing ? 'Simpan perubahan' : 'Buat akun' }}</button>
                    @if ($isEditing)<a href="{{ route('admin.akun.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 text-sm font-semibold">Batal</a>@endif
                </div>
            </form>
          </div>
        </dialog>
    </div>
