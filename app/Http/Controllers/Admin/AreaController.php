<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Meja; 
use App\Models\Activity; // Tambahan import untuk log aktivitas

class AreaController extends Controller
{
    /**
     * Menampilkan daftar Area
     */
    public function index()
    {
        $areas = Area::withCount('mejas')->orderBy('created_at', 'desc')->get()->keyBy('kode_area');
        $mejas = Meja::all()->keyBy('kode_meja');

        return view('admin.area.index', compact('areas', 'mejas'));
    }

    /**
     * Memproses Penyimpanan Data Visual (Foto 10MB, Fasilitas & Kapasitas)
     */
    public function updateVisual(Request $request)
    {
        $request->validate([
            'kode_meja'        => 'required|string',
            'kode_area'        => 'required|string',
            'kapasitas'        => 'required|integer|min:1',
            'gambar_area_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', 
            'fasilitas_1'      => 'nullable|string|max:255',
            'fasilitas_2'      => 'nullable|string|max:255',
            'fasilitas_3'      => 'nullable|string|max:255',
            'is_maintenance'   => 'nullable|boolean', // BARU
        ]);

        $area = Area::firstOrCreate(
            ['kode_area' => $request->kode_area],
            ['nama_area' => $request->nama_area ?? $request->kode_area]
        );

        if ($request->filled('nama_area')) {
            $area->nama_area = $request->nama_area;
        }

        if ($request->hasFile('gambar_area_file')) {
            $path = $request->file('gambar_area_file')->store('areas', 'public');
            $area->gambar = $path;
        }

        $area->fasilitas_1 = $request->fasilitas_1;
        $area->fasilitas_2 = $request->fasilitas_2;
        $area->fasilitas_3 = $request->fasilitas_3;
        $area->save();

        $meja = Meja::firstOrCreate(
            ['kode_meja' => $request->kode_meja],
            [
                'area_id'   => $area->id,
                'nama_meja' => $request->nama_meja ?? 'Meja ' . $request->kode_meja,
                'kapasitas' => $request->kapasitas
            ]
        );

        $meja->area_id   = $area->id;
        $meja->kapasitas = $request->kapasitas;
        if ($request->filled('nama_meja')) {
            $meja->nama_meja = $request->nama_meja;
        }

        // BARU: Status maintenance meja (checkbox tidak terkirim jika tidak dicentang => false)
        $maintenanceBaru  = $request->boolean('is_maintenance');
        $statusBerubah    = (bool) $meja->is_maintenance !== $maintenanceBaru;
        $meja->is_maintenance = $maintenanceBaru;

        $meja->save();

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Memperbarui detail visual & fasilitas Area ' . $area->nama_area . ' (Meja: ' . $meja->kode_meja . ')'
        ]);

        // BARU: Catat log khusus jika status maintenance berubah
        if ($statusBerubah) {
            Activity::create([
                'user_id'     => auth()->id(),
                'description' => 'Mengubah status meja ' . $meja->nama_meja . ' (' . $meja->kode_meja . ') menjadi ' . ($maintenanceBaru ? 'maintenance' : 'aktif kembali')
            ]);
        }

        return back()->with('success', 'Detail visual meja & fasilitas berhasil disimpan ke database!');
    }

    /**
     * Menyimpan data Area baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:255',
            'kode_area' => 'required|string|max:50|unique:areas,kode_area',
        ]);

        $area = Area::create([
            'nama_area' => $request->nama_area,
            'kode_area' => strtoupper($request->kode_area), 
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menambahkan data Area baru: ' . $area->nama_area
        ]);

        return back()->with('success', 'Data Area berhasil ditambahkan!');
    }

    /**
     * Memperbarui data Area yang sudah ada
     */
    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $request->validate([
            'nama_area' => 'required|string|max:255',
            'kode_area' => 'required|string|max:50|unique:areas,kode_area,' . $area->id,
        ]);

        $area->update([
            'nama_area' => $request->nama_area,
            'kode_area' => strtoupper($request->kode_area),
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Memperbarui data Area: ' . $area->nama_area
        ]);

        return back()->with('success', 'Data Area berhasil diperbarui!');
    }

    /**
     * Menghapus data Area dari database
     */
    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $areaName = $area->nama_area;
        $area->delete();

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menghapus data Area: ' . $areaName
        ]);

        return back()->with('success', 'Data Area berhasil dihapus!');
    }
}