<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Meja - Locus Caffe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
    </style>
</head>
<body x-data="{ sidebarOpen: false, modalOpen: false, editModalOpen: false, editData: {} }" class="text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        @include('admin.partials.sidebar')
        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex items-center justify-between z-10 shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h2 class="text-xl font-extrabold text-[#123F36]">Manajemen Meja / Spot</h2>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-8">
                
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-bold">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 font-bold">
                        <ul>@foreach ($errors->all() as $error) <li>- {{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <!-- Peringatan Jika Area Kosong -->
                @if($areas->isEmpty())
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-r-xl">
                    <p class="text-yellow-700 font-bold">Anda belum memiliki Area! Silakan buat Area terlebih dahulu sebelum menambahkan meja.</p>
                </div>
                @endif

                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <p class="text-gray-500 font-medium text-sm md:mb-0 mb-4">Tambahkan meja fisik ke dalam Area yang sudah dibuat.</p>
                    <button @click="modalOpen = true" @if($areas->isEmpty()) disabled class="opacity-50 cursor-not-allowed" @else class="bg-[#123F36] hover:bg-[#1C5348] transition" @endif class="text-[#E8DCC4] font-extrabold py-2.5 px-5 rounded-xl shadow-md flex items-center bg-[#123F36]">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Meja
                    </button>
                </div>

                <div class="bg-white rounded-2xl border border-[#E8DCC4] shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs text-gray-500 uppercase bg-[#F9F7F2] border-b border-[#E8DCC4]">
                                <tr>
                                    <th class="px-6 py-4 font-bold tracking-widest">No</th>
                                    <th class="px-6 py-4 font-bold tracking-widest">Kode & Nama</th>
                                    <th class="px-6 py-4 font-bold tracking-widest">Lokasi Area</th>
                                    <th class="px-6 py-4 font-bold tracking-widest text-center">Kapasitas</th>
                                    <!-- BARU: Kolom Status -->
                                    <th class="px-6 py-4 font-bold tracking-widest text-center">Status</th>
                                    <th class="px-6 py-4 font-bold tracking-widest text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mejas as $key => $meja)
                                <tr class="bg-white border-b border-gray-100 hover:bg-[#F9F7F2] transition">
                                    <td class="px-6 py-4 font-medium">{{ $key + 1 }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-extrabold text-[#123F36] text-base">{{ $meja->kode_meja }}</div>
                                        <div class="text-xs text-gray-500 font-medium">{{ $meja->nama_meja }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-[#123F36]">
                                        {{ $meja->area ? $meja->area->nama_area : 'Area Dihapus' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-[#E8DCC4]/50 text-[#123F36] px-3 py-1 rounded-full text-xs font-bold">{{ $meja->kapasitas }} Orang</span>
                                    </td>
                                    <!-- BARU: Sel Status -->
                                    <td class="px-6 py-4 text-center">
                                        @if($meja->is_maintenance)
                                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold">Maintenance</span>
                                        @else
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        <button @click="editModalOpen = true; editData = { id: {{ $meja->id }}, area_id: '{{ $meja->area_id }}', nama: '{{ $meja->nama_meja }}', kode: '{{ $meja->kode_meja }}', kapasitas: '{{ $meja->kapasitas }}' }" class="text-[#123F36] hover:bg-[#E8DCC4] p-2 rounded-lg inline-flex transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>

                                        <!-- BARU: Tombol Toggle Maintenance -->
                                        <form action="{{ route('admin.meja.toggleMaintenance', $meja->id) }}" method="POST" class="inline-block"
                                              onsubmit="return confirm('{{ $meja->is_maintenance ? 'Aktifkan kembali meja ini?' : 'Set meja ini ke status Maintenance?' }}');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="{{ $meja->is_maintenance ? 'Aktifkan kembali' : 'Set Maintenance' }}"
                                                    class="{{ $meja->is_maintenance ? 'text-green-600 hover:bg-green-100' : 'text-orange-500 hover:bg-orange-100' }} p-2 rounded-lg inline-flex transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.meja.destroy', $meja->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus Meja ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:bg-red-100 p-2 rounded-lg inline-flex transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <!-- BARU: colspan 5 -> 6 karena ada kolom Status -->
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada data Meja.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- ================= MODAL TAMBAH MEJA ================= -->
    <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-[#123F36] p-5 flex justify-between items-center">
                <h3 class="font-extrabold text-[#E8DCC4] text-lg">Tambah Meja Baru</h3>
                <button @click="modalOpen = false" class="text-[#E8DCC4] hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('admin.meja.store') }}" method="POST" class="p-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Pilih Lokasi Area</label>
                    <select name="area_id" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                        <option value="">-- Pilih Area --</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->nama_area }} ({{ $area->kode_area }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Kode Meja (Sesuai Denah)</label>
                    <input type="text" name="kode_meja" placeholder="Contoh: SI3-M1" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 focus:outline-none uppercase">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Nama Meja / Label</label>
                    <input type="text" name="nama_meja" placeholder="Contoh: Meja 1" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" min="1" value="4" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 focus:outline-none">
                </div>
                <button type="submit" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-3 rounded-xl shadow-md transition">Simpan Meja</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL EDIT MEJA ================= -->
    <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="editModalOpen = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-[#E8DCC4] p-5 flex justify-between items-center">
                <h3 class="font-extrabold text-[#123F36] text-lg">Edit Data Meja</h3>
                <button @click="editModalOpen = false" class="text-[#123F36]"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            
            <form :action="'/admin/meja/' + editData.id" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Pilih Lokasi Area</label>
                    <select name="area_id" x-model="editData.area_id" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] font-bold rounded-xl px-4 py-2.5 focus:outline-none">
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->nama_area }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Kode Meja</label>
                    <input type="text" name="kode_meja" x-model="editData.kode" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 uppercase">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Nama Meja</label>
                    <input type="text" name="nama_meja" x-model="editData.nama" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Kapasitas</label>
                    <input type="number" name="kapasitas" x-model="editData.kapasitas" min="1" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5">
                </div>
                <button type="submit" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-3 rounded-xl shadow-md transition">Update Meja</button>
            </form>
        </div>
    </div>

</body>
</html>