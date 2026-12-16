<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveAkunRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ManajemenAkunController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'akun', ...$request->only('q')]);
    }

    public function edit(User $user)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'akun', 'edit-jenis' => 'akun', 'edit' => $user->id]);
    }

    public function store(SaveAkunRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'akun'])->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update(SaveAkunRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if ($user->is(auth()->user()) && $user->role->value !== $validated['role']) {
            throw ValidationException::withMessages([
                'role' => 'ADMIN tidak dapat mengubah role akun sendiri.',
            ]);
        }

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'akun'])->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 403, 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        abort_if($user->role === UserRole::ADMIN && User::where('role', UserRole::ADMIN->value)
            ->where('is_active', true)
            ->count() <= 1, 409, 'Setidaknya harus ada satu ADMIN aktif.');

        $user->update(['is_active' => false]);

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'akun'])->with('success', 'Akun berhasil dinonaktifkan.');
    }
}
