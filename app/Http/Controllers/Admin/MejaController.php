<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meja;
use App\Models\Area;
use App\Models\Activity; // Tambahan import untuk log aktivitas

class MejaController extends Controller
{
    public function index()
    {
        $mejas = Meja::with('area')->orderBy('area_id')->orderBy('kode_meja')->get();
        $areas = Area::orderBy('nama_area')->get();
        
        return view('admin.meja.index', compact('mejas', 'areas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'area_id'   => 'required|exists:areas,id',
            'nama_meja' => 'required|string|max:255',
            'kode_meja' => 'required|string|max:50|unique:mejas,kode_meja',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $meja = Meja::create([
            'area_id'   => $request->area_id,
            'nama_meja' => $request->nama_meja,
            'kode_meja' => strtoupper($request->kode_meja),
            'kapasitas' => $request->kapasitas,
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menambahkan meja baru: ' . $meja->nama_meja . ' (' . $meja->kode_meja . ')'
        ]);

        return back()->with('success', 'Meja baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $meja = Meja::findOrFail($id);

        $request->validate([
            'area_id'   => 'required|exists:areas,id',
            'nama_meja' => 'required|string|max:255',
            'kode_meja' => 'required|string|max:50|unique:mejas,kode_meja,' . $meja->id,
            'kapasitas' => 'required|integer|min:1',
        ]);

        $meja->update([
            'area_id'   => $request->area_id,
            'nama_meja' => $request->nama_meja,
            'kode_meja' => strtoupper($request->kode_meja),
            'kapasitas' => $request->kapasitas,
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Memperbarui data meja: ' . $meja->nama_meja . ' (' . $meja->kode_meja . ')'
        ]);

        return back()->with('success', 'Data Meja berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $meja = Meja::findOrFail($id);
        $mejaName = $meja->nama_meja;
        $meja->delete();

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menghapus meja: ' . $mejaName
        ]);

        return back()->with('success', 'Meja berhasil dihapus!');
    }

    // BARU: Toggle status maintenance meja (on/off)
    public function toggleMaintenance($id)
    {
        $meja = Meja::findOrFail($id);
        $meja->is_maintenance = !$meja->is_maintenance;
        $meja->save();

        $statusText = $meja->is_maintenance ? 'maintenance' : 'aktif kembali';

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Mengubah status meja ' . $meja->nama_meja . ' (' . $meja->kode_meja . ') menjadi ' . $statusText
        ]);

        return back()->with('success', 'Meja ' . $meja->kode_meja . ' berhasil diubah menjadi ' . $statusText . '!');
    }
}