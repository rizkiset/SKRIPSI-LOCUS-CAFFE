<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - {{ $settings['cafe_name'] ?? 'Locus Caffe' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
    </style>
</head>
<body x-data="{ sidebarOpen: false, activeTab: '{{ session('active_tab', 'akun') }}' }" class="text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR SUPER ADMIN -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#123F36] text-[#E8DCC4] transition-transform duration-300 lg:static lg:translate-x-0 flex flex-col shadow-2xl">
            <div class="px-6 py-5 border-b border-[#276054]">
                <div class="flex items-center gap-3.5">
                    @if(!empty($cafeLogo))
                        <div class="w-11 h-11 rounded-full bg-[#F9F7F2] p-1.5 flex items-center justify-center shrink-0 shadow-sm ring-2 ring-[#E8DCC4]/25">
                            <img src="{{ asset('storage/' . $cafeLogo) }}" alt="{{ $cafeName ?? 'Locus Caffe' }}" class="w-full h-full object-contain">
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <h1 class="text-lg font-extrabold tracking-tight text-white leading-tight truncate">{{ $cafeName ?? 'Locus Caffe' }}</h1>
                        <span class="block mt-0.5 text-[10px] font-bold uppercase tracking-[0.18em] text-yellow-400">Super Admin</span>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <!-- AKSES KE MENU ADMIN OPERASIONAL -->
                <div class="pb-3 border-b border-[#276054]">
                    <p class="px-3 pb-2 text-[10px] font-bold text-[#E8DCC4]/60 uppercase tracking-widest">Akses Operasional</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-4 py-3 bg-[#276054]/70 hover:bg-[#276054] text-white rounded-xl font-bold transition border border-[#E8DCC4]/20 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            <span>Masuk Menu Admin</span>
                        </div>
                        <svg class="w-4 h-4 text-[#E8DCC4] transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <p class="px-3 pt-3 pb-1 text-[10px] font-bold text-[#E8DCC4]/60 uppercase tracking-widest">Super Admin Panel</p>
                
                <!-- Tab 1: Manajemen Akun & Log -->
                <button @click="activeTab = 'akun'" :class="activeTab === 'akun' ? 'bg-[#E8DCC4] text-[#123F36]' : 'hover:bg-[#276054] text-[#E8DCC4]'" class="w-full flex items-center px-4 py-3 rounded-xl font-bold transition text-left">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Manajemen Akun & Log</span>
                </button>

                <!-- Tab 2: Pengaturan Global & QRIS -->
                <button @click="activeTab = 'pengaturan'" :class="activeTab === 'pengaturan' ? 'bg-[#E8DCC4] text-[#123F36]' : 'hover:bg-[#276054] text-[#E8DCC4]'" class="w-full flex items-center px-4 py-3 rounded-xl font-bold transition text-left">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Pengaturan Global & QRIS</span>
                </button>
            </nav>

            <!-- Footer Profil & Logout -->
            <div class="p-4 border-t border-[#276054]">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-yellow-400 flex items-center justify-center text-[#123F36] font-extrabold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'SA', 0, 2)) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-bold text-white">{{ auth()->user()->name ?? 'Owner Kafe' }}</p>
                            <p class="text-xs text-yellow-400 font-semibold">Super Admin</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 hover:bg-red-400/10 p-2 rounded-lg transition" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F9F7F2]">
            
            <!-- Header -->
            <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex items-center justify-between z-10 shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h2 class="text-xl font-extrabold text-[#123F36]" x-text="activeTab === 'akun' ? 'Manajemen Akun & Log Aktivitas' : 'Pengaturan Global & QRIS'"></h2>
                </div>
                <div class="hidden sm:flex items-center space-x-3 text-xs font-bold">
                    <span class="bg-[#F9F7F2] text-[#123F36] px-3 py-1.5 rounded-lg border border-[#E8DCC4]">
                        Jeda Cleaning: {{ $settings['cleaning_buffer_minutes'] ?? 5 }} Menit
                    </span>
                    <span class="bg-[#F9F7F2] text-[#123F36] px-3 py-1.5 rounded-lg border border-[#E8DCC4]">
                        DP: {{ $settings['dp_percentage'] ?? 50 }}%
                    </span>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-8">

                <!-- Alert Global -->
                @if(session('success'))
                    <div class="bg-green-50 text-green-700 p-4 rounded-xl font-bold mb-6 border border-green-200 flex justify-between items-center">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold text-lg">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 text-red-700 p-4 rounded-xl font-bold mb-6 border border-red-200 flex justify-between items-center">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-red-700 font-bold text-lg">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 p-4 rounded-xl font-bold mb-6 border border-red-200">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- ================= TAB 1: MANAJEMEN AKUN & LOG ================= -->
                <div x-show="activeTab === 'akun'" class="space-y-8" x-data="{ showAddModal: false, showEditModal: false, editData: null }">

                    <!-- Statistik Ringkas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-[#E8DCC4] shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Akun Admin</p>
                                <p class="text-3xl font-extrabold text-[#123F36] mt-1">{{ $totalAdmins }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold">ADM</div>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-[#E8DCC4] shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Super Admin</p>
                                <p class="text-3xl font-extrabold text-[#123F36] mt-1">{{ $totalSuperAdmins }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center font-extrabold">SA</div>
                        </div>
                    </div>

                    <!-- Daftar Pengguna Sistem -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <h3 class="font-extrabold text-gray-700 text-lg">Daftar Pengguna Sistem</h3>
                            <button @click="showAddModal = true" class="bg-[#123F36] hover:bg-[#276054] text-[#E8DCC4] px-4 py-2.5 rounded-xl font-bold text-sm transition flex items-center shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Admin
                            </button>
                        </div>

                        <div class="bg-white rounded-2xl border border-[#E8DCC4] shadow-sm overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600">
                                <thead class="text-xs text-gray-500 uppercase bg-[#F9F7F2] border-b border-[#E8DCC4]">
                                    <tr>
                                        <th class="px-6 py-4 font-bold tracking-widest">Nama & Email</th>
                                        <th class="px-6 py-4 font-bold tracking-widest text-center">Role</th>
                                        <th class="px-6 py-4 font-bold tracking-widest text-center">Terdaftar</th>
                                        <th class="px-6 py-4 font-bold tracking-widest text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr class="border-b border-gray-100 hover:bg-[#F9F7F2]">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-[#123F36]">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($user->role === 'super_admin')
                                                <span class="bg-yellow-50 text-yellow-700 text-xs font-bold px-3 py-1 rounded-full border border-yellow-200">Super Admin</span>
                                            @else
                                                <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full border border-blue-200">Admin</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center text-xs font-medium text-gray-500">
                                            {{ $user->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-center flex justify-center items-center space-x-2">
                                            <button @click="editData = {{ $user->toJson() }}; showEditModal = true" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-lg transition" title="Edit Akun">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            
                                            @if(auth()->id() !== $user->id)
                                                <form action="{{ route('super_admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?');" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg transition" title="Hapus Akun">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic px-2">Akun Anda</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Riwayat Log Aktivitas Sistem -->
                    <div class="space-y-4 pt-4 border-t border-[#E8DCC4]">
                        <h3 class="font-extrabold text-gray-700 text-lg flex items-center">
                            <svg class="w-5 h-5 mr-2 text-[#123F36]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Riwayat Log Aktivitas Sistem
                        </h3>

                        <div class="bg-white rounded-2xl border border-[#E8DCC4] shadow-sm p-6">
                            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                                @forelse($activities as $log)
                                    <div class="flex items-start space-x-4 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                        <div class="w-8 h-8 rounded-full bg-[#123F36]/10 text-[#123F36] flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                                            {{ strtoupper(substr($log->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-bold text-[#123F36]">
                                                    {{ $log->user->name ?? 'System' }}
                                                    @if(isset($log->user->role))
                                                        <span class="ml-1 text-[10px] px-2 py-0.5 rounded bg-[#F9F7F2] text-gray-500 border border-[#E8DCC4]">{{ $log->user->role }}</span>
                                                    @endif
                                                </p>
                                                <span class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d/m H:i') }})</span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-0.5">{{ $log->description }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500 text-center py-6 italic">Belum ada riwayat aktivitas yang tercatat dalam sistem.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- MODAL TAMBAH ADMIN -->
                    <div x-show="showAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                        <div @click.outside="showAddModal = false" class="bg-white p-6 rounded-2xl w-full max-w-md shadow-xl border border-[#E8DCC4]">
                            <h3 class="font-extrabold text-[#123F36] text-xl mb-4">Tambah Admin Baru</h3>
                            <form action="{{ route('super_admin.users.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
                                    <select name="role" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                        <option value="admin">Admin Biasa</option>
                                        <option value="super_admin">Super Admin</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                                    <input type="password" name="password" required minlength="8" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div class="flex justify-end pt-4 space-x-2">
                                    <button type="button" @click="showAddModal = false" class="px-4 py-2 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                                    <button type="submit" class="bg-[#123F36] text-[#E8DCC4] font-bold px-4 py-2 rounded-xl hover:bg-[#276054]">Simpan Akun</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- MODAL EDIT ADMIN -->
                    <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                        <div @click.outside="showEditModal = false" class="bg-white p-6 rounded-2xl w-full max-w-md shadow-xl border border-[#E8DCC4]">
                            <h3 class="font-extrabold text-[#123F36] text-xl mb-4">Edit Akun Admin</h3>
                            <form :action="editData ? `{{ url('super-admin/users') }}/${editData.id}` : ''" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" :value="editData?.name" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" :value="editData?.email" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
                                    <select name="role" :value="editData?.role" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                        <option value="admin">Admin Biasa</option>
                                        <option value="super_admin">Super Admin</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Password Baru <span class="text-xs text-red-500 font-normal">(Kosongkan jika tidak diubah)</span></label>
                                    <input type="password" name="password" minlength="8" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#123F36]">
                                </div>
                                <div class="flex justify-end pt-4 space-x-2">
                                    <button type="button" @click="showEditModal = false" class="px-4 py-2 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                                    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-xl hover:bg-blue-700">Update Akun</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- ================= TAB 2: PENGATURAN GLOBAL & QRIS ================= -->
                <div x-show="activeTab === 'pengaturan'" class="space-y-6" style="display: none;">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        
                        <!-- Panel 1: Identitas, Aturan DP & Jeda Cleaning Table (Soft-Code) -->
                        <div class="bg-white p-6 rounded-2xl border border-[#E8DCC4] shadow-sm">
                            <h3 class="font-extrabold text-[#123F36] text-lg mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Aturan DP & Waktu Jeda Cleaning Table
                            </h3>
                            <form action="{{ route('super_admin.settings.update') }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')
                             

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Persentase DP (%)</label>
                                        <input type="number" name="dp_percentage" min="0" max="100" step="1" value="{{ old('dp_percentage', $settings['dp_percentage'] ?? 50) }}" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                        <p class="text-[11px] text-gray-500 mt-1">Default: 50% dari total pesanan.</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Batas Waktu Bayar DP (Menit)</label>
                                        <input type="number" name="dp_timeout_minutes" min="1" max="1440" value="{{ old('dp_timeout_minutes', $settings['dp_timeout_minutes'] ?? 15) }}" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                        <p class="text-[11px] text-gray-500 mt-1">Otomatis batal jika lewat batas ini.</p>
                                    </div>
                                </div>

                                <!-- FITUR BARU: SOFT-CODE WAKTU JEDA CLEANING TABLE -->
                                <div class="p-4 rounded-xl bg-[#F9F7F2] border border-[#E8DCC4]">
                                    <label class="block text-sm font-extrabold text-[#123F36] mb-1">
                                        Waktu Jeda Cleaning Table / Pembersihan Meja (Menit)
                                    </label>
                                    <input type="number" name="cleaning_buffer_minutes" min="0" max="240" value="{{ old('cleaning_buffer_minutes', $settings['cleaning_buffer_minutes'] ?? 5) }}" required class="w-full bg-white border border-[#123F36]/30 rounded-xl px-4 py-2.5 font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                    <p class="text-xs text-gray-600 mt-1.5">
                                        *Jeda waktu otomatis setelah jam selesai reservasi sebelum meja dapat dipesan kembali oleh pelanggan berikutnya (isi <strong>0</strong> jika tanpa jeda).
                                    </p>
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="w-full bg-[#123F36] hover:bg-[#276054] text-[#E8DCC4] font-bold py-3 rounded-xl transition shadow-sm">
                                        Simpan Aturan Booking & Cleaning
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Panel 2: Edit Nama Dan logo caffe-->
                        <div class="bg-white p-6 rounded-2xl border border-[#E8DCC4] shadow-sm">
                            <h3 class="font-extrabold text-[#123F36] text-lg mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                Edit Nama Kafe &amp; Logo
                            </h3>
                            <form action="{{ route('super_admin.settings.branding') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Kafe</label>
                                    <input type="text" name="cafe_name"
                                           value="{{ old('cafe_name', $settings['cafe_name'] ?? \App\Models\Setting::getValue('cafe_name', 'Locus Caffe')) }}"
                                           required
                                           placeholder="Masukkan nama kafe..."
                                           class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                </div>

                                @php
                                    $currentLogo = $settings['cafe_logo'] ?? \App\Models\Setting::getValue('cafe_logo');
                                @endphp

                                <div class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-[#F9F7F2] rounded-xl border border-[#E8DCC4]">
                                    <div class="w-28 h-28 rounded-2xl bg-white border border-[#E8DCC4] flex items-center justify-center overflow-hidden shrink-0 p-2">
                                        @if(!empty($currentLogo))
                                            <img id="logoPreviewImg" src="{{ asset('storage/' . $currentLogo) }}" alt="Logo Kafe" class="w-full h-full object-contain">
                                        @else
                                            <img id="logoPreviewImg" src="" alt="Preview Logo" class="hidden w-full h-full object-contain">
                                            <span id="logoPlaceholderText" class="text-xs text-gray-400 text-center px-2 font-semibold">Belum ada logo</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 w-full">
                                        <label class="block text-sm font-bold text-[#123F36] mb-1">Upload Logo Kafe Baru</label>
                                        <input type="file" name="cafe_logo" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                               onchange="if(this.files && this.files[0]){ const img = document.getElementById('logoPreviewImg'); const txt = document.getElementById('logoPlaceholderText'); img.src = URL.createObjectURL(this.files[0]); img.classList.remove('hidden'); if(txt) txt.classList.add('hidden'); }"
                                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#123F36] file:text-[#E8DCC4] hover:file:bg-[#276054]">
                                        <p class="text-[11px] text-gray-500 mt-2">Format: PNG, JPG, WEBP, SVG (Maks. 5MB). Disarankan rasio 1:1 (persegi) dengan latar transparan.</p>
                                    </div>
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="w-full bg-[#123F36] hover:bg-[#276054] text-[#E8DCC4] font-bold py-3 rounded-xl transition shadow-sm">
                                        Simpan Nama &amp; Logo Kafe
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Panel 3: Konfigurasi API Payment Gateway -->
                        <!-- <div class="bg-white p-6 rounded-2xl border border-[#E8DCC4] shadow-sm lg:col-span-2">
                            <h3 class="font-extrabold text-[#123F36] text-lg mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Konfigurasi API Payment Gateway
                            </h3>
                            <form action="{{ route('super_admin.settings.payment') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Environment Mode</label>
                                    <select name="payment_env" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                        <option value="sandbox" {{ ($settings['payment_env'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Testing)</option>
                                        <option value="production" {{ ($settings['payment_env'] ?? '') === 'production' ? 'selected' : '' }}>Production (Live)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Server Key (Secret API)</label>
                                    <input type="password" name="payment_server_key" value="{{ old('payment_server_key', $settings['payment_server_key'] ?? '') }}" placeholder="SB-Mid-server-xxxxxxxx" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Client Key (Public API)</label>
                                    <input type="text" name="payment_client_key" value="{{ old('payment_client_key', $settings['payment_client_key'] ?? '') }}" placeholder="SB-Mid-client-xxxxxxxx" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
                                </div>
                                <div class="md:col-span-3 pt-2">
                                    <button type="submit" class="w-full md:w-auto px-8 bg-[#123F36] hover:bg-[#276054] text-[#E8DCC4] font-bold py-3 rounded-xl transition shadow-sm">
                                        Simpan Kredensial API
                                    </button>
                                </div>
                            </form>
                        </div> -->
<!-- Panel: Jam Operasional Kafe -->
<div class="bg-white p-6 rounded-2xl border border-[#E8DCC4] shadow-sm lg:col-span-2">
    <h3 class="font-extrabold text-[#123F36] text-lg mb-1 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Jam Operasional Kafe
    </h3>
    <p class="text-xs text-gray-500 mb-4">Pelanggan hanya dapat memesan waktu reservasi di dalam rentang jam ini.</p>

    <form action="{{ route('super_admin.settings.hours') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Jam Buka</label>
            <input type="time" name="cafe_open_time" required
                   value="{{ old('cafe_open_time', substr(\App\Models\Setting::getValue('cafe_open_time', '10:00'), 0, 5)) }}"
                   class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Jam Tutup</label>
            <input type="time" name="cafe_close_time" required
                   value="{{ old('cafe_close_time', substr(\App\Models\Setting::getValue('cafe_close_time', '22:00'), 0, 5)) }}"
                   class="w-full bg-[#F9F7F2] border border-[#E8DCC4] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] transition">
        </div>
        <div>
            <button type="submit" class="w-full bg-[#123F36] hover:bg-[#276054] text-[#E8DCC4] font-bold py-3 rounded-xl transition shadow-sm">
                Simpan Jam Operasional
            </button>
        </div>
    </form>
</div>
                        <!-- PENGATURAN WHATSAPP SERAH TERIMA ORDER (MARKETING -> OPERASIONAL) -->
                        <div class="bg-white rounded-3xl p-6 border-2 border-[#E8DCC4] shadow-sm mt-6">
                            <div class="border-b border-[#E8DCC4] pb-4 mb-5">
                                <h3 class="text-lg font-extrabold text-[#123F36]">Pengaturan WhatsApp Serah Terima Orderan</h3>
                                <p class="text-xs text-gray-500 mt-1">Atur nomor WhatsApp pengirim (Marketing) dan penerima (PIC Operasional) untuk distribusi invoice PDF tanpa hardcode.</p>
                            </div>

                            <form action="{{ route('super_admin.pengaturan.whatsapp') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @csrf

                                <!-- Nomor Pengirim (Marketing) -->
                                <div class="bg-[#F9F7F2] p-4 rounded-2xl border border-[#E8DCC4] space-y-3">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#123F36]">1. Pihak Pengirim (Marketing / Admin)</p>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1">Label / Nama Divisi Pengirim</label>
                                        <input type="text" name="nama_pic_marketing"
                                               value="{{ \App\Models\Setting::getValue('nama_pic_marketing', 'Tim Marketing Locus Caffe') }}"
                                               placeholder="Contoh: Admin Marketing Locus"
                                               class="w-full bg-white border border-[#E8DCC4] rounded-xl px-3.5 py-2 text-sm font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WhatsApp Pengirim (Marketing)</label>
                                        <input type="text" name="wa_marketing" required
                                               value="{{ \App\Models\Setting::getValue('wa_marketing', '') }}"
                                               placeholder="Contoh: 081234567890"
                                               class="w-full bg-white border border-[#E8DCC4] rounded-xl px-3.5 py-2 text-sm font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                                        <p class="text-[11px] text-gray-500 mt-1">Tercetak pada dokumen PDF sebagai identitas resmi pengirim order.</p>
                                    </div>
                                </div>

                                <!-- Nomor Penerima (Operasional) -->
                                <div class="bg-[#F9F7F2] p-4 rounded-2xl border border-[#E8DCC4] space-y-3">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#123F36]">2. Pihak Penerima (PIC Operasional)</p>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1">Label / Nama PIC Operasional</label>
                                        <input type="text" name="nama_pic_operasional"
                                               value="{{ \App\Models\Setting::getValue('nama_pic_operasional', 'PIC Operasional (Kitchen & Bar)') }}"
                                               placeholder="Contoh: Head Bar / Kitchen Locus"
                                               class="w-full bg-white border border-[#E8DCC4] rounded-xl px-3.5 py-2 text-sm font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WhatsApp Penerima (Operasional)</label>
                                        <input type="text" name="wa_operasional" required
                                               value="{{ \App\Models\Setting::getValue('wa_operasional', '') }}"
                                               placeholder="Contoh: 089876543210"
                                               class="w-full bg-white border border-[#E8DCC4] rounded-xl px-3.5 py-2 text-sm font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                                        <p class="text-[11px] text-gray-500 mt-1">Nomor tujuan otomatis saat Marketing mengklik tombol kirim WA.</p>
                                    </div>
                                </div>

                                <div class="md:col-span-2 flex justify-end">
                                    <button type="submit" class="bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold px-6 py-2.5 rounded-xl shadow transition text-sm">
                                        Simpan Pengaturan WhatsApp
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>