<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StandarBiaya;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StandarBiayaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('standarBiaya.view');

        $standarBiaya = StandarBiaya::orderBy('nama_kab_kota')->paginate(10);

        return view('admin.standar-biaya.index', compact('standarBiaya'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('standarBiaya.create');

        return view('admin.standar-biaya.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('standarBiaya.create');

        $validated = $request->validate([
            'nama_kab_kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'uang_harian' => 'required|numeric|min:0',
            'penginapan' => 'required|numeric|min:0',
        ]);

        StandarBiaya::create($validated);

        return redirect()->route('admin.standar-biaya.index')
            ->with('success', 'Standar biaya berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StandarBiaya $standarBiaya)
    {
        Gate::authorize('standarBiaya.update');

        return view('admin.standar-biaya.edit', compact('standarBiaya'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StandarBiaya $standarBiaya)
    {
        Gate::authorize('standarBiaya.update');

        $validated = $request->validate([
            'nama_kab_kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'uang_harian' => 'required|numeric|min:0',
            'penginapan' => 'required|numeric|min:0',
        ]);

        $standarBiaya->update($validated);

        return redirect()->route('admin.standar-biaya.index')
            ->with('success', 'Standar biaya berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StandarBiaya $standarBiaya)
    {
        Gate::authorize('standarBiaya.delete');

        $standarBiaya->delete();

        return redirect()->route('admin.standar-biaya.index')
            ->with('success', 'Standar biaya berhasil dihapus.');
    }
}