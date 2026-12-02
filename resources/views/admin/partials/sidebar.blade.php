<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#123F36] text-[#E8DCC4] transition-transform duration-300 lg:static lg:translate-x-0 flex flex-col shadow-2xl">
    <div class="flex items-center justify-between p-6 border-b border-[#276054]">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">Locus Admin</h1>
            @if(Auth::check() && Auth::user()->role === 'super_admin')
                <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-400">Mode Super Admin</span>
            @endif
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden text-[#E8DCC4] hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <!-- TOMBOL KEMBALI KE SUPER ADMIN (HANYA TAMPIL UNTUK SUPER_ADMIN) -->
        @if(Auth::check() && Auth::user()->role === 'super_admin')
            <div class="pb-3 mb-2 border-b border-[#276054]">
                <a href="{{ route('super_admin.dashboard') }}" class="flex items-center justify-between px-4 py-3 bg-yellow-400 hover:bg-yellow-300 text-[#123F36] rounded-xl font-extrabold transition shadow-md group">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path></svg>
                        <span class="text-sm">Panel Super Admin</span>
                    </div>
                </a>
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </a>

        <!-- MENU BARU: DAFTAR RESERVASI -->
        <a href="{{ route('admin.reservasi.index') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.reservasi.*') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            Daftar Reservasi
        </a>

        <!-- <p class="px-4 pt-4 pb-2 text-xs font-bold text-[#E8DCC4]/50 uppercase tracking-widest">Laporan</p> -->
        <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Laporan
        </a>

        <!-- <p class="px-4 pt-4 pb-2 text-xs font-bold text-[#E8DCC4]/50 uppercase tracking-widest">Master Data</p> -->
        <a href="{{ route('admin.area.index') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.area.*') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            Area & Meja Visual
        </a>

        <!-- AKTIF: Data Meja (tempat fitur Maintenance Meja) -->
        <!-- <a href="{{ route('admin.meja.index') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.meja.*') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path></svg>
            Data Meja
        </a> -->

        <a href="{{ route('admin.menu.index') }}" class="flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.menu.*') ? 'bg-[#E8DCC4] text-[#123F36] font-bold' : 'hover:bg-[#276054] text-[#E8DCC4] font-medium' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            Menu Kafe
        </a>
    </nav>

    <!-- Footer Profil & Logout -->
    <div class="p-4 border-t border-[#276054]">
        <div class="flex items-center justify-between px-2 py-1">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full {{ (Auth::user()->role ?? '') === 'super_admin' ? 'bg-yellow-400 text-[#123F36]' : 'bg-[#E8DCC4] text-[#123F36]' }} flex items-center justify-center font-extrabold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </div>
                <div class="ml-3">
                    <p class="text-sm font-bold text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-xs {{ (Auth::user()->role ?? '') === 'super_admin' ? 'text-yellow-400 font-semibold' : 'text-[#E8DCC4]/70' }}">
                        {{ (Auth::user()->role ?? '') === 'super_admin' ? 'Super Admin' : 'Admin' }}
                    </p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="text-[#E8DCC4] hover:text-red-400 p-2 rounded-lg transition" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </div>
</aside>