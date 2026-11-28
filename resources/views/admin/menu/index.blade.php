<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Locus Caffe Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
        .label-mono { font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }
    </style>
</head>
@php
    $menuCollection = collect($menus ?? []);
    $totalMenu      = $menuCollection->count();

    // Deteksi menu yang tidak aktif / sold out dari kolom keterangan
    $menuSoldOut    = $menuCollection->filter(function ($m) {
        $ket = mb_strtolower(trim((string) ($m->keterangan ?? '')));
        return str_contains($ket, 'sold out') || str_contains($ket, 'habis') || str_contains($ket, 'kosong');
    })->count();

    $menuAktif      = max(0, $totalMenu - $menuSoldOut);
    $totalKategori  = collect($categories ?? [])->count();
@endphp
<body x-data="{
        sidebarOpen: false,
        showMenuModal: false,
        showCategoryListModal: false,
        showAddCategoryModal: false,
        editMode: false,
        currentMenu: null,
        searchQuery: '',
        selectedCategory: 'all'
    }" class="text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR ADMIN -->
        @include('admin.partials.sidebar')

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F9F7F2]">
            <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex flex-wrap items-center justify-between gap-3 z-10 shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123F36]">Kelola Menu &amp; Kategori</h2>
                        <p class="text-xs font-medium text-gray-500">Total {{ $totalMenu }} menu terdaftar dalam {{ $totalKategori }} kategori</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button @click="showCategoryListModal = true" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-3 rounded-xl text-sm transition">
                        Lihat Kategori ({{ $totalKategori }})
                    </button>
                    <button @click="showAddCategoryModal = true" class="bg-[#276054] hover:bg-[#1f4a41] text-white font-bold py-2 px-3 rounded-xl shadow text-sm transition">
                        + Tambah Kategori
                    </button>
                    <button @click="showMenuModal = true; editMode = false; currentMenu = null;" class="bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-bold py-2 px-3 rounded-xl shadow text-sm transition">
                        + Tambah Menu
                    </button>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-6 space-y-5">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl font-bold flex justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ===== RINGKASAN JUMLAH MENU & KATEGORI ===== --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-4 border-2 border-[#E8DCC4]">
                        <p class="label-mono text-[9px] text-gray-500">Total Menu Ditambahkan</p>
                        <p class="mt-1.5 text-3xl font-extrabold text-[#123F36] tabular-nums">{{ $totalMenu }}</p>
                        <p class="mt-1 text-xs text-gray-500">semua item di katalog</p>
                    </div>

                    <div class="bg-[#123F36] rounded-2xl p-4 border-2 border-[#123F36] text-[#E8DCC4]">
                        <p class="label-mono text-[9px] text-[#E8DCC4]/75">Menu Aktif / Tersedia</p>
                        <p class="mt-1.5 text-3xl font-extrabold text-white tabular-nums">{{ $menuAktif }}</p>
                        <p class="mt-1 text-xs text-[#E8DCC4]/75">siap dipesan pelanggan</p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 border-2 border-[#E8DCC4]">
                        <p class="label-mono text-[9px] text-gray-500">Menu Sold Out / Habis</p>
                        <p class="mt-1.5 text-3xl font-extrabold tabular-nums {{ $menuSoldOut > 0 ? 'text-[#9B2C1F]' : 'text-[#123F36]' }}">{{ $menuSoldOut }}</p>
                        <p class="mt-1 text-xs text-gray-500">status nonaktif / sold out</p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 border-2 border-[#E8DCC4]">
                        <p class="label-mono text-[9px] text-gray-500">Total Kategori</p>
                        <p class="mt-1.5 text-3xl font-extrabold text-[#123F36] tabular-nums">{{ $totalKategori }}</p>
                        <p class="mt-1 text-xs text-gray-500">kelompok sajian kafe</p>
                    </div>
                </div>

                {{-- ===== TABEL DAFTAR MENU + FILTER CEPAT ===== --}}
                <div class="bg-white rounded-3xl p-6 border-2 border-[#E8DCC4] shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-lg font-extrabold text-[#123F36]">Daftar Menu</h3>
                            <p class="text-xs text-gray-500">Gunakan sakelar pada kolom Aksi untuk mengaktifkan atau menandai menu Sold Out.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" x-model="searchQuery" placeholder="Cari nama menu..."
                                   class="bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-3 py-2 text-xs font-semibold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                            <select x-model="selectedCategory"
                                    class="bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-3 py-2 text-xs font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                                <option value="all">Semua Kategori ({{ $totalMenu }})</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->menus_count ?? $menuCollection->where('menu_category_id', $cat->id)->count() }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="text-xs uppercase bg-[#F9F7F2] text-[#123F36] font-extrabold">
                                <tr>
                                    <th class="px-4 py-3 rounded-tl-xl">Foto &amp; Menu</th>
                                    <th class="px-4 py-3">Kategori</th>
                                    <th class="px-4 py-3">Harga</th>
                                    <th class="px-4 py-3">Status / Keterangan</th>
                                    <th class="px-4 py-3 text-right rounded-tr-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($menus as $menu)
                                @php
                                    $ketLower  = mb_strtolower(trim((string) ($menu->keterangan ?? '')));
                                    $isSoldOut = str_contains($ketLower, 'sold out') || str_contains($ketLower, 'habis') || str_contains($ketLower, 'kosong');
                                    $isActive  = !$isSoldOut;
                                @endphp
                                <tr x-show="(selectedCategory === 'all' || selectedCategory == '{{ $menu->menu_category_id }}') && '{{ addslashes(mb_strtolower($menu->name)) }}'.includes(searchQuery.toLowerCase())"
                                    class="border-b border-[#E8DCC4]/50 transition {{ $isSoldOut ? 'bg-red-50/30 opacity-75' : 'hover:bg-[#F9F7F2]/50' }}">
                                    <td class="px-4 py-3 flex items-center gap-3">
                                        <img src="{{ $menu->image ? asset('storage/'.$menu->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100' }}"
                                             class="w-12 h-12 rounded-lg object-cover shrink-0 {{ $isSoldOut ? 'grayscale' : '' }}">
                                        <div>
                                            <p class="font-bold text-[#123F36] text-base">{{ $menu->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $menu->description }}</p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-bold">{{ $menu->category->name ?? '-' }}</td>
                                    <td class="px-4 py-3 font-bold tabular-nums">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        @if($isSoldOut)
                                            <span class="inline-block border border-[#E9B8B0] bg-[#FBE6E2] text-[#9B2C1F] font-bold text-[0.65rem] px-2.5 py-1 rounded-full">
                                                {{ $menu->keterangan ?: 'Sold Out' }}
                                            </span>
                                        @elseif($menu->keterangan)
                                            <span class="inline-block bg-[#123F36] text-[#E8DCC4] font-bold text-[0.65rem] px-2.5 py-1 rounded-full">
                                                {{ $menu->keterangan }}
                                            </span>
                                        @else
                                            <span class="inline-block border border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36] font-bold text-[0.65rem] px-2.5 py-1 rounded-full">
                                                Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            {{-- Toggle Switch Active / Inactive (Sold Out) --}}
                                            <form action="{{ route('admin.menu.toggleStatus', $menu->id) }}" method="POST" class="inline-flex items-center mr-1">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        role="switch"
                                                        aria-checked="{{ $isActive ? 'true' : 'false' }}"
                                                        title="{{ $isActive ? 'Aktif (Klik untuk ubah ke Sold Out)' : 'Inactive / Sold Out (Klik untuk Aktifkan)' }}"
                                                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $isActive ? 'bg-[#123F36]' : 'bg-gray-300' }}">
                                                    <span class="sr-only">Toggle Status Menu</span>
                                                    <span aria-hidden="true"
                                                          class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $isActive ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                                </button>
                                            </form>

                                            {{-- Icon Edit --}}
                                            <button type="button"
                                                    @click="showMenuModal = true; editMode = true; currentMenu = {{ json_encode($menu) }};"
                                                    title="Edit Menu"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>

                                            {{-- Icon Delete --}}
                                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus menu ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="Hapus Menu"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400 font-medium">
                                        Belum ada menu yang ditambahkan. Klik tombol <strong>+ Tambah Menu</strong> di kanan atas.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH KATEGORI -->
    <div x-show="showAddCategoryModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center bg-[#123F36] bg-opacity-60 backdrop-blur-md p-4">
        <div @click.away="showAddCategoryModal = false" class="bg-white w-full max-w-md rounded-3xl p-6 shadow-2xl relative">
            <button @click="showAddCategoryModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
            <h3 class="text-xl font-extrabold text-[#123F36] uppercase mb-4">Tambah Kategori Baru</h3>
            
            <form action="{{ route('admin.menu.storeCategory') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Frappe, Main Course" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]">
                </div>
                <div class="text-right">
                    <button type="submit" class="bg-[#276054] hover:bg-[#1f4a41] text-white font-bold py-2 px-6 rounded-xl transition">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL FORM MENU -->
    <div x-show="showMenuModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center bg-[#123F36] bg-opacity-60 backdrop-blur-md p-4">
        <div @click.away="showMenuModal = false" class="bg-white w-full max-w-2xl rounded-3xl p-6 shadow-2xl relative">
            <button @click="showMenuModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
            <h3 class="text-2xl font-extrabold text-[#123F36] uppercase mb-4" x-text="editMode ? 'Edit Menu' : 'Tambah Menu'"></h3>
            
            <form :action="editMode ? '{{ url('admin/menu') }}/' + currentMenu.id : '{{ route('admin.menu.store') }}'" method="POST" enctype="multipart/form-data">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Nama Menu</label>
                        <input type="text" name="name" :value="editMode ? currentMenu.name : ''" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Pilih Kategori</label>
                        <select name="menu_category_id" :value="editMode ? currentMenu.menu_category_id : ''" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Harga (Rp)</label>
                        <input type="number" name="price" :value="editMode ? currentMenu.price : ''" required min="0" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Keterangan Khusus</label>
                        <input type="text" name="keterangan" :value="editMode ? currentMenu.keterangan : ''" placeholder="Misal: Promo / Sold Out" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Deskripsi (Maks 80 Karakter)</label>
                        <textarea name="description" maxlength="80" rows="2" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 text-sm font-bold focus:ring-[#123F36]" x-text="editMode ? currentMenu.description : ''"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Upload Gambar</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm">
                    </div>
                </div>
                <div class="mt-6 text-right">
                    <button type="submit" class="bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-bold py-2 px-6 rounded-xl transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LIST KATEGORI (HAPUS KATEGORI) -->
    <div x-show="showCategoryListModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center bg-[#123F36] bg-opacity-60 backdrop-blur-md p-4">
        <div @click.away="showCategoryListModal = false" class="bg-white w-full max-w-md rounded-3xl p-6 shadow-2xl relative">
            <button @click="showCategoryListModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
            <h3 class="text-xl font-extrabold text-[#123F36] uppercase mb-4">Daftar Kategori ({{ $totalKategori }})</h3>
            <ul class="space-y-2 max-h-64 overflow-y-auto">
                @foreach($categories as $cat)
                <li class="flex justify-between items-center bg-[#F9F7F2] p-3 rounded-xl border border-[#E8DCC4]">
                    <span class="font-bold text-[#123F36]">{{ $cat->name }} <small>({{ $cat->menus_count }} menu)</small></span>
                    <form action="{{ route('admin.menu.destroyCategory', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Menu yang terkait juga akan terhapus!');">
                        @csrf @method('DELETE')
                        <button class="text-red-500 font-bold text-xs hover:underline">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

</body>
</html>