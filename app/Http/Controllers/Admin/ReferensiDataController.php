<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KodeAnggaran;
use App\Models\StandarBiaya;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReferensiDataController extends Controller
{
    public function index(Request $request)
    {
        $sections = ['kode-anggaran', 'standar-biaya', 'akun'];
        $section = in_array($request->query('jenis'), $sections, true)
            ? $request->query('jenis')
            : 'kode-anggaran';
        $search = trim((string) $request->query('q', ''));

        $kodeAnggarans = KodeAnggaran::query()
            ->withSum('barisMatriks as terpakai_uh', 'uh_rencana')
            ->withSum('barisMatriks as terpakai_representatif', 'representatif_rencana')
            ->withSum('barisMatriks as terpakai_transport', 'transport_rencana')
            ->withSum('barisMatriks as terpakai_penginapan', 'penginapan_rencana')
            ->when($section === 'kode-anggaran' && $search !== '', fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query
                    ->where('kode_pok', 'like', "%{$search}%")
                    ->orWhere('uraian', 'like', "%{$search}%")))
            ->orderBy('kode_pok')->paginate(10)->withQueryString();

        $standarBiayas = StandarBiaya::query()
            ->when($section === 'standar-biaya' && $search !== '', fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query
                    ->where('nama_kab_kota', 'like', "%{$search}%")
                    ->orWhere('provinsi', 'like', "%{$search}%")))
            ->orderBy('nama_kab_kota')->paginate(10)->withQueryString();

        $users = User::query()
            ->when($section === 'akun' && $search !== '', fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query
                    ->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")))
            ->orderBy('nama')->paginate(10)->withQueryString();

        $editing = null;
        if ($request->filled('edit') && $request->query('edit-jenis') === $section) {
            $model = match ($section) {
                'kode-anggaran' => KodeAnggaran::query()
                    ->withSum('barisMatriks as terpakai_uh', 'uh_rencana')
                    ->withSum('barisMatriks as terpakai_representatif', 'representatif_rencana')
                    ->withSum('barisMatriks as terpakai_transport', 'transport_rencana')
                    ->withSum('barisMatriks as terpakai_penginapan', 'penginapan_rencana')->find($request->query('edit')),
                'standar-biaya' => StandarBiaya::find($request->query('edit')),
                'akun' => User::find($request->query('edit')),
            };
            abort_unless($model, 404);
            $editing = $model;
        }

        return view('admin.referensi-data', compact(
            'section', 'kodeAnggarans', 'standarBiayas', 'users', 'editing'
        ));
    }
}
