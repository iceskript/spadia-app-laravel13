<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveKodeAnggaranRequest;
use App\Models\KodeAnggaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KodeAnggaranController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran', ...$request->only('q')]);
    }

    public function edit(KodeAnggaran $kodeAnggaran)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran', 'edit-jenis' => 'kode-anggaran', 'edit' => $kodeAnggaran->id]);
    }

    public function store(SaveKodeAnggaranRequest $request): RedirectResponse
    {
        KodeAnggaran::create($request->validated());

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran'])->with('success', 'Kode anggaran berhasil ditambahkan.');
    }

    public function update(SaveKodeAnggaranRequest $request, KodeAnggaran $kodeAnggaran): RedirectResponse
    {
        $kodeAnggaran->update($request->validated());

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran'])->with('success', 'Kode anggaran berhasil diperbarui.');
    }

    public function destroy(KodeAnggaran $kodeAnggaran): RedirectResponse
    {
        if ($kodeAnggaran->barisMatriks()->exists()) {
            return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran'])->with('error', 'Kode anggaran tidak dapat dihapus karena sudah dipakai pada laporan.');
        }

        $kodeAnggaran->delete();

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'kode-anggaran'])->with('success', 'Kode anggaran berhasil dihapus.');
    }
}

