<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Manajemen Meja - Locus Caffe Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- ================= SVG ASSETS (IKON MEJA & KURSI) ================= -->
    <svg width="0" height="0" class="hidden">
        <symbol id="icon-table" viewBox="0 0 100 100">
            <ellipse cx="50" cy="50" rx="42" ry="42" fill="rgba(18, 63, 54, 0.08)" />
            <path d="M 32 17 C 32 6, 68 6, 68 17 C 64 8, 36 8, 32 17 Z" fill="#734722" />
            <rect x="34" y="13" width="32" height="17" rx="6" fill="#E8DCC4" stroke="#CBB896" stroke-width="1.5"/>
            <path d="M 32 83 C 32 94, 68 94, 68 83 C 64 92, 36 92, 32 83 Z" fill="#734722" />
            <rect x="34" y="70" width="32" height="17" rx="6" fill="#E8DCC4" stroke="#CBB896" stroke-width="1.5"/>
            <path d="M 17 32 C 6 32, 6 68, 17 68 C 8 64, 8 36, 17 32 Z" fill="#734722" />
            <rect x="13" y="34" width="17" height="32" rx="6" fill="#E8DCC4" stroke="#CBB896" stroke-width="1.5"/>
            <path d="M 83 32 C 94 32, 94 68, 83 68 C 92 64, 92 36, 83 32 Z" fill="#734722" />
            <rect x="70" y="34" width="17" height="32" rx="6" fill="#E8DCC4" stroke="#CBB896" stroke-width="1.5"/>
            <rect x="23" y="23" width="54" height="54" rx="12" fill="#D2A26A" stroke="#B0804B" stroke-width="2"/>
            <rect x="25" y="25" width="50" height="50" rx="10" fill="none" stroke="#E2B783" stroke-width="1"/>
            <circle cx="47" cy="48" r="6" fill="#F4F1EA" stroke="#D3CCC0" stroke-width="1"/>
            <circle cx="47" cy="48" r="4.5" fill="#123F36"/>
            <path d="M 47 43 C 45 46, 45 50, 47 53 C 49 50, 49 46, 47 43 Z" fill="#3B7A6A"/>
            <path d="M 42 48 C 45 46, 49 46, 52 48 C 49 50, 45 50, 42 48 Z" fill="#4D8C7B"/>
            <circle cx="55" cy="54" r="3" fill="#E2DAD0" stroke="#B8AEA0" stroke-width="1"/>
            <circle cx="55" cy="54" r="1.5" fill="#C5BBAA"/>
        </symbol>
    </svg>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
        .area-box { padding: 0.5rem; display: flex; flex-direction: column; position: relative; border-radius: 0.5rem; overflow: hidden; transition: all 0.2s ease; }
        .bg-indor { background-color: #E3ECE9; border: 2px solid #123F36; }
        .bg-semi-indor { background-color: #E8DCC4; border: 2px solid #C4B18B; }
        .bg-outdor { background-color: #F7E8C8; border: 2px solid #D9B875; }
        .bg-fasilitas { background-color: #EAE6DF; border: 2px solid #BDB5A6; }
        .area-title { font-size: 0.72rem; font-weight: 800; text-align: center; color: #123F36; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; flex-shrink: 0; }
        .meja-container { flex-grow: 1; min-height: 0; width: 100%; height: 100%; }
        .meja-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; background: transparent; border: none; padding: 2px; width: 100%; height: 100%; min-height: 0; min-width: 0; }
        .meja-btn:hover { transform: scale(1.12); z-index: 20; }
        .meja-icon-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; min-height: 0; width: 100%; }
        .meja-icon { max-width: 100%; max-height: 100%; object-fit: contain; }
        .meja-label { font-size: 0.58rem; font-weight: 800; color: #E8DCC4; margin-top: 2px; background-color: #123F36; padding: 1px 7px; border-radius: 99px; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15); transition: all 0.2s; }
        .meja-btn:hover .meja-label { background-color: #276054; color: #FFFFFF; }
        .fasilitas-text { color: #123F36; font-weight: 800; text-align: center; font-size: 0.8rem; letter-spacing: 0.05em; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; }
    </style>
</head>
<body x-data="{ 
    sidebarOpen: false,
    showModal: false, 
    
    dbAreas: @js($areas ?? []),
    dbMejas: @js($mejas ?? []),

    // BARU: cek apakah meja sedang maintenance (untuk tampilan abu-abu di denah)
    isMaintenance(kode) {
        let meja = this.dbMejas[kode];
        return meja ? !!meja.is_maintenance : false;
    },

    editForm: {
        kode_meja: '',
        kode_area: '',
        nama_meja: '',
        nama_area: '',
        kapasitas: 4,
        is_maintenance: false,
        gambar_area: '',
        fasilitas_1: '',
        fasilitas_2: '',
        fasilitas_3: ''
    },
    
    openEdit(idMeja, namaMejaDefault, namaAreaDefault, kodeAreaGroup) {
        let meja = this.dbMejas[idMeja];
        let area = this.dbAreas[kodeAreaGroup];

        this.editForm.kode_meja = idMeja;
        this.editForm.kode_area = kodeAreaGroup;
        this.editForm.nama_meja = meja ? meja.nama_meja : namaMejaDefault;
        this.editForm.nama_area = (area && area.nama_area) ? area.nama_area : namaAreaDefault;
        this.editForm.kapasitas = meja ? meja.kapasitas : 4;
        this.editForm.is_maintenance = meja ? !!meja.is_maintenance : false;

        if (area && area.gambar) {
            this.editForm.gambar_area = '/storage/' + area.gambar;
        } else {
            if (kodeAreaGroup.includes('IN')) {
                this.editForm.gambar_area = 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80';
            } else if (kodeAreaGroup.includes('OUT')) {
                this.editForm.gambar_area = 'https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?auto=format&fit=crop&w=600&q=80';
            } else {
                this.editForm.gambar_area = 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=600&q=80';
            }
        }

        this.editForm.fasilitas_1 = (area && area.fasilitas_1) ? area.fasilitas_1 : 'Indor AC Dingin & Nyaman';
        this.editForm.fasilitas_2 = (area && area.fasilitas_2) ? area.fasilitas_2 : 'Colokan Charger Tiap Meja';
        this.editForm.fasilitas_3 = (area && area.fasilitas_3) ? area.fasilitas_3 : 'Kursi Busa Empuk & Ergonomis';
        
        this.showModal = true;
    },

    handleFileUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        const maxSize = 10 * 1024 * 1024; // 10 MB
        if (file.size > maxSize) {
            alert('Gagal! Ukuran foto terlalu besar. Maksimal ukuran file adalah 10 MB.');
            event.target.value = '';
            return;
        }

        this.editForm.gambar_area = URL.createObjectURL(file);
    }
}" class="text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
       @include('admin.partials.sidebar')
        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F9F7F2]">
            
            <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex items-center justify-between z-10 shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123F36]">Visual Editor: Area & Meja</h2>
                        <p class="text-xs font-medium text-gray-500">Klik meja pada denah untuk mengedit kapasitas, gambar, & fasilitas.</p>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-6">

                <!-- Notifikasi Sukses -->
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-bold flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
                    </div>
                @endif

                <!-- GRID MAP DENAH -->
                <div class="bg-white border-2 border-[#E8DCC4] rounded-3xl p-4 md:p-8 relative overflow-x-auto shadow-sm">
                    <div class="relative min-w-[1000px] h-[1400px] grid grid-cols-12 gap-3" style="grid-template-rows: repeat(28, minmax(0, 1fr));">
                        
                        <!-- Kompas -->
                        <div class="absolute -top-2 right-2 w-24 h-24 opacity-80 pointer-events-none flex flex-col items-center justify-center font-bold text-xs text-[#123F36]">
                            <span>U</span>
                            <div class="flex items-center justify-center w-full">
                                <span class="mr-1">B</span>
                                <svg class="w-12 h-12 text-[#123F36]" viewBox="0 0 100 100" fill="currentColor">
                                    <polygon points="50,0 60,40 100,50 60,60 50,100 40,60 0,50 40,40" fill="#123F36" />
                                    <polygon points="50,0 50,50 100,50" fill="#276054" />
                                    <polygon points="50,100 50,50 0,50" fill="#276054" />
                                </svg>
                                <span class="ml-1">T</span>
                            </div>
                            <span>S</span>
                        </div>

                        <!-- INDOR 3 & 4 -->
                        <div class="col-start-1 col-span-2 row-start-1 row-span-5 area-box bg-indor">
                            <span class="area-title">Indor 3 & 4</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-4 gap-1">
                                <button @click="openEdit('IN34-01', 'MEJA 1', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('IN34-02', 'MEJA 2', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('IN34-03', 'MEJA 3', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-03') ? 'bg-gray-500' : ''">M3</span></button>
                                <button @click="openEdit('IN34-05', 'MEJA 5', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-05') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-05') ? 'bg-gray-500' : ''">M5</span></button>
                                <button @click="openEdit('IN34-06', 'MEJA 6', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-06') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-06') ? 'bg-gray-500' : ''">M6</span></button>
                                <button @click="openEdit('IN34-07', 'MEJA 7', 'Indor 3 & 4', 'IN34')" :class="isMaintenance('IN34-07') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-4"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN34-07') ? 'bg-gray-500' : ''">M7</span></button>
                            </div>
                        </div>

                        <!-- INDOR 2 -->
                        <div class="col-start-1 col-span-2 row-start-6 row-span-3 area-box bg-indor">
                            <span class="area-title">Indor 2</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-2 gap-1 px-1 pb-1">
                                <button @click="openEdit('IN2-01', 'MEJA 1', 'Indor 2', 'IN2')" :class="isMaintenance('IN2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN2-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('IN2-02', 'MEJA 2', 'Indor 2', 'IN2')" :class="isMaintenance('IN2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN2-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('IN2-03', 'MEJA 3', 'Indor 2', 'IN2')" :class="isMaintenance('IN2-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN2-03') ? 'bg-gray-500' : ''">M3</span></button>
                            </div>
                        </div>

                        <div class="col-start-1 col-span-3 row-start-9 row-span-3 area-box bg-fasilitas"><div class="fasilitas-text">STAGE AREA</div></div>

                        <!-- OUTDOR 2 -->
                        <div class="col-start-1 col-span-2 row-start-13 row-span-3 area-box bg-outdor">
                            <span class="area-title">Outdor 2</span>
                            <div class="meja-container grid grid-cols-1 grid-rows-2 gap-2 px-6">
                                <button @click="openEdit('OUT2-01', 'MEJA 1', 'Outdor 2', 'OUT2')" :class="isMaintenance('OUT2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT2-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('OUT2-02', 'MEJA 2', 'Outdor 2', 'OUT2')" :class="isMaintenance('OUT2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT2-02') ? 'bg-gray-500' : ''">M2</span></button>
                            </div>
                        </div>

                        <!-- INDOR 1 -->
                        <div class="col-start-1 col-span-2 row-start-17 row-span-4 area-box bg-indor">
                            <span class="area-title">Indor 1</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-4 gap-1">
                                <button @click="openEdit('IN1-01', 'MEJA 1', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('IN1-02', 'MEJA 2', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('IN1-03', 'MEJA 3', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-03') ? 'bg-gray-500' : ''">M3</span></button>
                                <button @click="openEdit('IN1-04', 'MEJA 4', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-04') ? 'bg-gray-500' : ''">M4</span></button>
                                <button @click="openEdit('IN1-05', 'MEJA 5', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-05') ? 'bg-gray-500' : ''">M5</span></button>
                                <button @click="openEdit('IN1-06', 'MEJA 6', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-06') ? 'bg-gray-500' : ''">M6</span></button>
                                <button @click="openEdit('IN1-07', 'MEJA 7', 'Indor 1', 'IN1')" :class="isMaintenance('IN1-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('IN1-07') ? 'bg-gray-500' : ''">M7</span></button>
                            </div>
                        </div>

                        <div class="col-start-1 col-span-1 row-start-22 row-span-2 area-box bg-fasilitas"><div class="fasilitas-text">KM</div></div>

                        <!-- SEMI INDOR 3 -->
                        <div class="col-start-4 col-span-5 row-start-1 row-span-5 area-box bg-semi-indor">
                            <span class="area-title">Semi Indor 3</span>
                            <div class="meja-container grid grid-cols-4 grid-rows-2 gap-2 px-4 pb-2">
                                <button @click="openEdit('SI3-01', 'MEJA 1', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('SI3-05', 'MEJA 5', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-05') ? 'bg-gray-500' : ''">M5</span></button>
                                <button @click="openEdit('SI3-02', 'MEJA 2', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('SI3-06', 'MEJA 6', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-06') ? 'bg-gray-500' : ''">M6</span></button>
                                <button @click="openEdit('SI3-03', 'MEJA 3', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-03') ? 'bg-gray-500' : ''">M3</span></button>
                                <button @click="openEdit('SI3-07', 'MEJA 7', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-07') ? 'bg-gray-500' : ''">M7</span></button>
                                <button @click="openEdit('SI3-04', 'MEJA 4', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-04') ? 'bg-gray-500' : ''">M4</span></button>
                                <button @click="openEdit('SI3-08', 'MEJA 8', 'Semi Indor 3', 'SI3')" :class="isMaintenance('SI3-08') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI3-08') ? 'bg-gray-500' : ''">M8</span></button>
                            </div>
                        </div>

                        <!-- OUTDOR 3 -->
                        <div class="col-start-4 col-span-5 row-start-6 row-span-2 area-box bg-outdor">
                            <span class="area-title">Outdor 3</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-1 gap-12 px-12 pb-2">
                                <button @click="openEdit('OUT3-01', 'MEJA 1', 'Outdor 3', 'OUT3')" :class="isMaintenance('OUT3-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT3-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('OUT3-02', 'MEJA 2', 'Outdor 3', 'OUT3')" :class="isMaintenance('OUT3-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT3-02') ? 'bg-gray-500' : ''">M2</span></button>
                            </div>
                        </div>

                        <!-- OUTDOR 1 -->
                        <div class="col-start-4 col-span-5 row-start-12 row-span-7 area-box bg-outdor">
                            <span class="area-title">Outdor 1</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-4 gap-x-16 gap-y-2 px-12 pb-2">
                                <button @click="openEdit('OUT1-01', 'MEJA 1', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('OUT1-02', 'MEJA 2', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('OUT1-03', 'MEJA 3', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-03') ? 'bg-gray-500' : ''">M3</span></button>
                                <button @click="openEdit('OUT1-06', 'MEJA 6', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-06') ? 'bg-gray-500' : ''">M6</span></button>
                                <button @click="openEdit('OUT1-05', 'MEJA 5', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-05') ? 'bg-gray-500' : ''">M5</span></button>
                                <button @click="openEdit('OUT1-07', 'MEJA 7', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-07') ? 'bg-gray-500' : ''">M7</span></button>
                                <button @click="openEdit('OUT1-08', 'MEJA 8', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-08') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-08') ? 'bg-gray-500' : ''">M8</span></button>
                                <button @click="openEdit('OUT1-09', 'MEJA 9', 'Outdor 1', 'OUT1')" :class="isMaintenance('OUT1-09') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('OUT1-09') ? 'bg-gray-500' : ''">M9</span></button>
                            </div>
                        </div>

                        <div class="col-start-3 col-span-7 row-start-20 row-span-1 area-box bg-fasilitas"><div class="fasilitas-text" style="font-size:0.75rem;">TEMBOK ROASTER PEMISAH</div></div>

                        <!-- SEMI INDOR 2 -->
                        <div class="col-start-10 col-span-3 row-start-1 row-span-8 area-box bg-semi-indor">
                            <span class="area-title">Semi Indor 2</span>
                            <div class="meja-container grid grid-cols-1 grid-rows-4 gap-2 px-10 pb-4">
                                <button @click="openEdit('SI2-01', 'MEJA 1', 'Semi Indor 2', 'SI2')" :class="isMaintenance('SI2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI2-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('SI2-02', 'MEJA 2', 'Semi Indor 2', 'SI2')" :class="isMaintenance('SI2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI2-02') ? 'bg-gray-500' : ''">M2</span></button>
                                <button @click="openEdit('SI2-03', 'MEJA 3', 'Semi Indor 2', 'SI2')" :class="isMaintenance('SI2-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI2-03') ? 'bg-gray-500' : ''">M3</span></button>
                                <button @click="openEdit('SI2-04', 'MEJA 4', 'Semi Indor 2', 'SI2')" :class="isMaintenance('SI2-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI2-04') ? 'bg-gray-500' : ''">M4</span></button>
                            </div>
                        </div>

                        <!-- SEMI INDOR 1 -->
                        <div class="col-start-10 col-span-3 row-start-9 row-span-4 area-box bg-semi-indor">
                            <span class="area-title">Semi Indor 1</span>
                            <div class="meja-container grid grid-cols-2 grid-rows-3 gap-2 px-2 pb-1">
                                <button @click="openEdit('SI1-01', 'MEJA 1', 'Semi Indor 1', 'SI1')" :class="isMaintenance('SI1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1 row-span-2 h-full"><div class="meja-icon-wrapper"><svg class="meja-icon" style="max-height:80%"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI1-01') ? 'bg-gray-500' : ''">M1</span></button>
                                <button @click="openEdit('SI1-02', 'MEJA 2', 'Semi Indor 1', 'SI1')" :class="isMaintenance('SI1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI1-02') ? 'bg-gray-500' : ''" style="font-size:0.5rem">M2</span></button>
                                <button @click="openEdit('SI1-03', 'MEJA 3', 'Semi Indor 1', 'SI1')" :class="isMaintenance('SI1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isMaintenance('SI1-03') ? 'bg-gray-500' : ''" style="font-size:0.5rem">M3</span></button>
                                <div class="col-start-1 col-span-2 row-start-3 bg-[#123F36] flex items-center justify-center text-[#E8DCC4] font-bold text-[0.65rem] tracking-widest rounded shadow-sm">FOTOBOTH</div>
                            </div>
                        </div>

                        <div class="col-start-10 col-span-3 row-start-13 row-span-2 area-box bg-fasilitas"><div class="fasilitas-text">BAR AREA</div></div>
                        <div class="col-start-10 col-span-3 row-start-15 row-span-4 area-box bg-fasilitas"><div class="fasilitas-text flex-col">KASIR & <br> KITCHEN AREA</div></div>
                        <div class="col-start-1 col-span-8 row-start-22 row-span-7 area-box bg-fasilitas"><div class="fasilitas-text text-xl tracking-widest text-[#123F36]">PARKING AREA</div></div>
                        <div class="col-start-9 col-span-4 row-start-21 row-span-8 area-box bg-fasilitas"><div class="fasilitas-text text-lg tracking-wider text-[#123F36]">OFFICE AREA</div></div>

                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- ================= MODAL EDIT (POST FORM KE BACKEND) ================= -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-[#123F36] bg-opacity-60 backdrop-blur-md p-4">
        
        <div @click.away="showModal = false" x-transition class="bg-white w-full max-w-5xl rounded-3xl p-6 md:p-8 shadow-2xl transform transition-all flex flex-col relative overflow-hidden border border-[#E8DCC4]">
            
            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="mb-6 border-b border-[#E8DCC4] pb-4">
                <h3 class="text-2xl md:text-3xl font-extrabold text-[#123F36] uppercase tracking-tight">
                    Edit Detail: <span x-text="editForm.nama_meja"></span>
                </h3>
                <p class="text-gray-500 font-bold text-sm mt-1" x-text="'KODE: ' + editForm.kode_meja + ' | LOKASI: ' + editForm.nama_area"></p>
            </div>

            <!-- Form dikirim langsung ke Route admin.area.updateVisual -->
            <form action="{{ route('admin.area.updateVisual') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8">
                @csrf
                
                <!-- Hidden inputs agar data ID terkirim ke controller -->
                <input type="hidden" name="kode_meja" :value="editForm.kode_meja">
                <input type="hidden" name="kode_area" :value="editForm.kode_area">
                <input type="hidden" name="nama_area" :value="editForm.nama_area">
                <input type="hidden" name="nama_meja" :value="editForm.nama_meja">

                <!-- KIRI: Preview Gambar & Input Gambar -->
                <div class="w-full md:w-5/12 flex flex-col gap-4">
                    <div class="relative w-full h-48 md:h-64 rounded-2xl overflow-hidden shadow-md group border border-[#E8DCC4]">
                        <img :src="editForm.gambar_area" alt="Preview Gambar" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#123F36]/90 via-[#123F36]/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-[#E8DCC4]">
                            <p class="font-extrabold text-xl drop-shadow-md">Preview Tampilan User</p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Upload Gambar Area</label>
                        <input type="file" name="gambar_area_file" accept="image/*" @change="handleFileUpload" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#123F36] file:text-[#E8DCC4] hover:file:bg-[#1C5348] cursor-pointer">
                        <p class="text-xs text-gray-500 mt-1">*Format gambar (JPG, PNG, WEBP). Maksimal ukuran 10 MB.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-[#123F36] mb-1">Kapasitas Kursi (Orang)</label>
                        <input type="number" name="kapasitas" x-model="editForm.kapasitas" min="1" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#123F36] text-sm font-bold">
                    </div>

                    <!-- BARU: Toggle Status Maintenance Meja -->
                    <div class="flex items-center justify-between bg-orange-50 border border-orange-200 rounded-xl px-4 py-3">
                        <div class="pr-4">
                            <p class="text-sm font-bold text-orange-700">Status Maintenance</p>
                            <p class="text-xs text-orange-600">Jika aktif, meja ini tidak bisa dipesan pelanggan.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                            <input type="checkbox" name="is_maintenance" value="1" x-model="editForm.is_maintenance" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-500 transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </div>
                
                <!-- KANAN: Form Fasilitas -->
                <div class="w-full md:w-7/12 flex flex-col justify-between bg-[#F9F7F2] p-6 rounded-2xl border border-[#E8DCC4]">
                    <div>
                        <h4 class="text-[#123F36] font-extrabold text-lg uppercase mb-4 flex items-center border-b border-[#E8DCC4] pb-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit Fasilitas Tersedia
                        </h4>
                        
                        <div class="space-y-4">
                            <!-- Fasilitas 1 -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Fasilitas Utama (Teks Ikon Centang)</label>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-l-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0 border border-[#123F36]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <input type="text" name="fasilitas_1" x-model="editForm.fasilitas_1" class="w-full bg-white border border-l-0 border-[#E8DCC4] text-[#123F36] font-bold rounded-r-xl px-4 py-2 focus:outline-none text-sm">
                                </div>
                            </div>
                            
                            <!-- Fasilitas 2 -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Fasilitas Kedua (Teks Ikon Petir)</label>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-l-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0 border border-[#123F36]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <input type="text" name="fasilitas_2" x-model="editForm.fasilitas_2" class="w-full bg-white border border-l-0 border-[#E8DCC4] text-[#123F36] font-bold rounded-r-xl px-4 py-2 focus:outline-none text-sm">
                                </div>
                            </div>
                            
                            <!-- Fasilitas 3 -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Fasilitas Ketiga (Teks Ikon Bintang)</label>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-l-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0 border border-[#123F36]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                    </div>
                                    <input type="text" name="fasilitas_3" x-model="editForm.fasilitas_3" class="w-full bg-white border border-l-0 border-[#E8DCC4] text-[#123F36] font-bold rounded-r-xl px-4 py-2 focus:outline-none text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan Form Nyata -->
                    <div class="mt-8 pt-4 border-t border-[#E8DCC4] flex justify-end">
                        <button type="button" @click="showModal = false" class="text-gray-500 font-bold hover:text-gray-700 px-6 py-3 mr-2">Batal</button>
                        <button type="submit" class="bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-3 px-8 rounded-xl shadow-md transition flex items-center">
                            Simpan Perubahan
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>

</body>
</html>