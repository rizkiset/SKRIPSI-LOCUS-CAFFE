<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\Activity; // Tambahan import untuk log aktivitas
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::withCount('menus')->get();
        $menus = Menu::with('category')->latest()->get();
        return view('admin.menu.index', compact('categories', 'menus'));
    }

    // Fungsi Baru: Tambah Kategori Saja
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:menu_categories,name',
        ]);

        MenuCategory::create([
            'name' => $request->name
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menambahkan kategori menu baru: ' . $request->name
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_category_id' => 'required|exists:menu_categories,id',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string|max:80',
            'keterangan'       => 'nullable|string|max:255',
            'price'            => 'required|numeric|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        Menu::create([
            'menu_category_id' => $request->menu_category_id,
            'name'             => $request->name,
            'description'      => $request->description,
            'keterangan'       => $request->keterangan,
            'price'            => $request->price,
            'image'            => $imagePath,
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menambahkan menu baru: ' . $request->name
        ]);

        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'menu_category_id' => 'required|exists:menu_categories,id',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string|max:80',
            'keterangan'       => 'nullable|string|max:255',
            'price'            => 'required|numeric|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image) Storage::disk('public')->delete($menu->image);
            $menu->image = $request->file('image')->store('menus', 'public');
        }

        $menu->update([
            'menu_category_id' => $request->menu_category_id,
            'name'             => $request->name,
            'description'      => $request->description,
            'keterangan'       => $request->keterangan,
            'price'            => $request->price,
        ]);

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Memperbarui data menu: ' . $request->name
        ]);

        return back()->with('success', 'Menu berhasil diupdate!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menuName = $menu->name;
        
        if ($menu->image) Storage::disk('public')->delete($menu->image);
        $menu->delete();

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menghapus menu: ' . $menuName
        ]);

        return back()->with('success', 'Menu berhasil dihapus!');
    }

    public function destroyCategory($id)
    {
        $category = MenuCategory::findOrFail($id);
        $categoryName = $category->name;
        $category->delete();

        // Catat log aktivitas
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menghapus kategori menu: ' . $categoryName
        ]);

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
    public function toggleStatus($id)
    {
        $menu = Menu::findOrFail($id);

        $ketLower  = mb_strtolower(trim((string) ($menu->keterangan ?? '')));
        $isSoldOut = str_contains($ketLower, 'sold out')
            || str_contains($ketLower, 'habis')
            || str_contains($ketLower, 'kosong');

        if ($isSoldOut) {
            // Aktifkan kembali menu
            $menu->keterangan = null;
            $pesan = 'Menu "' . $menu->name . '" kembali Aktif (Tersedia).';
        } else {
            // Tandai menu tidak aktif / Sold Out
            $menu->keterangan = 'Sold Out';
            $pesan = 'Menu "' . $menu->name . '" diubah menjadi Tidak Aktif (Sold Out).';
        }

        $menu->save();

        if (class_exists(\App\Models\Activity::class)) {
            \App\Models\Activity::create([
                'user_id'     => auth()->id(),
                'description' => $pesan,
            ]);
        }

        return back()->with('success', $pesan);
    }
}