<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveStandarBiayaRequest;
use App\Models\StandarBiaya;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StandarBiayaController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya', ...$request->only('q')]);
    }

    public function edit(StandarBiaya $standarBiaya)
    {
        return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya', 'edit-jenis' => 'standar-biaya', 'edit' => $standarBiaya->id]);
    }

    public function store(SaveStandarBiayaRequest $request): RedirectResponse
    {
        StandarBiaya::create($request->validated());

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya'])->with('success', 'Standar biaya berhasil ditambahkan.');
    }

    public function update(SaveStandarBiayaRequest $request, StandarBiaya $standarBiaya): RedirectResponse
    {
        $standarBiaya->update($request->validated());

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya'])->with('success', 'Standar biaya berhasil diperbarui.');
    }

    public function destroy(StandarBiaya $standarBiaya): RedirectResponse
    {
        if ($standarBiaya->barisMatriks()->exists()) {
            return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya'])->with('error', 'Standar biaya tidak dapat dihapus karena sudah dipakai pada laporan.');
        }

        $standarBiaya->delete();

        return redirect()->route('admin.referensi-data.index', ['jenis' => 'standar-biaya'])->with('success', 'Standar biaya berhasil dihapus.');
    }
}
