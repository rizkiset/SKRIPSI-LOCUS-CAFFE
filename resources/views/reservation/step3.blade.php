@extends('layouts.app')

@section('content')

<!-- ================= SVG ASSETS ================= -->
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

<!-- ================= ALPINE JS: INTEGRASI STATUS BOOKED & JEDA CLEANING DINAMIS ================= -->
<div x-data="{ 
    showModal: false, 
    selectedMeja: null,
    selectedAreaName: '',
    
    kapasitas: 4,
    gambarArea: '',
    fasilitas_1: '',
    fasilitas_2: '',
    fasilitas_3: '',
    
    isCurrentTableBooked: false,
    isCurrentTableMaintenance: false,
    availableAgainTime: '',
    
    dbAreas: @js($areas ?? []),
    dbMejas: @js($mejasKeyed ?? []),
    bookedTables: @js($bookedTables ?? []),
    maintenanceTables: @js($maintenanceTables ?? []),

    isMaintenance(kodeMeja) {
        return this.maintenanceTables[kodeMeja] === true;
    },

    isBooked(kodeMeja) {
        let meja = this.dbMejas[kodeMeja];
        let mejaId = meja ? meja.id : kodeMeja;
        return (this.bookedTables[mejaId] !== undefined || this.bookedTables[kodeMeja] !== undefined)
            || this.isMaintenance(kodeMeja);
    },

    openTable(kodeMeja, namaMejaDefault, namaAreaDefault, kodeAreaGroup) {
        let meja = this.dbMejas[kodeMeja];
        let areaKey = Object.keys(this.dbAreas).find(k => kodeMeja.startsWith(k)) || kodeAreaGroup;
        let area = this.dbAreas[areaKey] || this.dbAreas[kodeAreaGroup];

        let mejaId = meja ? meja.id : kodeMeja;
        this.isCurrentTableBooked = this.isBooked(kodeMeja);
        this.isCurrentTableMaintenance = this.isMaintenance(kodeMeja);
        this.availableAgainTime = this.bookedTables[mejaId] || this.bookedTables[kodeMeja] || '';

        this.selectedMeja = {
            id: mejaId,
            nama: meja ? meja.nama_meja : namaMejaDefault,
            kode: kodeMeja
        };

        this.selectedAreaName = (area && area.nama_area) ? area.nama_area : namaAreaDefault;
        this.kapasitas = meja ? meja.kapasitas : 4;
        
        if (area && area.gambar) {
            this.gambarArea = '/storage/' + area.gambar;
        } else {
            if (kodeAreaGroup.includes('IN')) {
                this.gambarArea = 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80';
            } else if (kodeAreaGroup.includes('OUT')) {
                this.gambarArea = 'https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?auto=format&fit=crop&w=600&q=80';
            } else {
                this.gambarArea = 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=600&q=80';
            }
        }

        this.fasilitas_1 = (area && area.fasilitas_1) ? area.fasilitas_1 : 'Sirkulasi Udara Nyaman';
        this.fasilitas_2 = (area && area.fasilitas_2) ? area.fasilitas_2 : 'Colokan Charger Tiap Meja';
        this.fasilitas_3 = (area && area.fasilitas_3) ? area.fasilitas_3 : 'Kursi Busa Empuk & Ergonomis';
        
        this.showModal = true;
    }
}" class="flex flex-col h-full bg-[#F9F7F2] p-2 md:p-6 rounded-3xl">
    
    <!-- Header Page -->
    <div class="flex items-center mb-6">
        <a href="{{ route('reservation.step2') }}" class="p-2 -ml-2 text-[#123F36] hover:opacity-75 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="ml-2">
<h2 class="text-2xl font-extrabold text-[#123F36] tracking-tight">Denah Interaktif {{ $cafeName ?? 'Locus Caffe' }}</h2>            <p class="text-sm text-gray-600 font-medium">Meja yang berwarna abu-abu sudah terpesan pada jam tersebut.</p>
        </div>
    </div>

    <!-- MAIN MAP CONTAINER -->
    <div class="flex-grow bg-white border-2 border-[#E8DCC4] rounded-3xl p-4 md:p-8 relative overflow-x-auto shadow-sm">
        <div class="relative min-w-[1000px] h-[1400px] grid grid-cols-12 gap-3" style="grid-template-rows: repeat(28, minmax(0, 1fr));">
            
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
                    <button @click="openTable('IN34-01', 'MEJA 1', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('IN34-02', 'MEJA 2', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('IN34-03', 'MEJA 3', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-03') ? 'bg-gray-500' : ''">M3</span></button>
                    <button @click="openTable('IN34-05', 'MEJA 5', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-05') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-05') ? 'bg-gray-500' : ''">M5</span></button>
                    <button @click="openTable('IN34-06', 'MEJA 6', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-06') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-06') ? 'bg-gray-500' : ''">M6</span></button>
                    <button @click="openTable('IN34-07', 'MEJA 7', 'Indor 3 & 4', 'IN')" :class="isBooked('IN34-07') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-4"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN34-07') ? 'bg-gray-500' : ''">M7</span></button>
                </div>
            </div>

            <!-- INDOR 2 -->
            <div class="col-start-1 col-span-2 row-start-6 row-span-3 area-box bg-indor">
                <span class="area-title">Indor 2</span>
                <div class="meja-container grid grid-cols-2 grid-rows-2 gap-1 px-1 pb-1">
                    <button @click="openTable('IN2-01', 'MEJA 1', 'Indor 2', 'IN')" :class="isBooked('IN2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN2-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('IN2-02', 'MEJA 2', 'Indor 2', 'IN')" :class="isBooked('IN2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN2-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('IN2-03', 'MEJA 3', 'Indor 2', 'IN')" :class="isBooked('IN2-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN2-03') ? 'bg-gray-500' : ''">M3</span></button>
                </div>
            </div>

            <!-- STAGE AREA -->
            <div class="col-start-1 col-span-3 row-start-9 row-span-3 area-box bg-fasilitas">
                <div class="fasilitas-text">STAGE AREA</div>
            </div>

            <!-- OUTDOR 2 -->
            <div class="col-start-1 col-span-2 row-start-13 row-span-3 area-box bg-outdor">
                <span class="area-title">Outdor 2</span>
                <div class="meja-container grid grid-cols-1 grid-rows-2 gap-2 px-6">
                    <button @click="openTable('OUT2-01', 'MEJA 1', 'Outdor 2', 'OUT')" :class="isBooked('OUT2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT2-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('OUT2-02', 'MEJA 2', 'Outdor 2', 'OUT')" :class="isBooked('OUT2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT2-02') ? 'bg-gray-500' : ''">M2</span></button>
                </div>
            </div>

            <!-- INDOR 1 -->
            <div class="col-start-1 col-span-2 row-start-17 row-span-4 area-box bg-indor">
                <span class="area-title">Indor 1</span>
                <div class="meja-container grid grid-cols-2 grid-rows-4 gap-1">
                    <button @click="openTable('IN1-01', 'MEJA 1', 'Indor 1', 'IN')" :class="isBooked('IN1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('IN1-02', 'MEJA 2', 'Indor 1', 'IN')" :class="isBooked('IN1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('IN1-03', 'MEJA 3', 'Indor 1', 'IN')" :class="isBooked('IN1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-03') ? 'bg-gray-500' : ''">M3</span></button>
                    <button @click="openTable('IN1-04', 'MEJA 4', 'Indor 1', 'IN')" :class="isBooked('IN1-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-04') ? 'bg-gray-500' : ''">M4</span></button>
                    <button @click="openTable('IN1-05', 'MEJA 5', 'Indor 1', 'IN')" :class="isBooked('IN1-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-05') ? 'bg-gray-500' : ''">M5</span></button>
                    <button @click="openTable('IN1-06', 'MEJA 6', 'Indor 1', 'IN')" :class="isBooked('IN1-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-06') ? 'bg-gray-500' : ''">M6</span></button>
                    <button @click="openTable('IN1-07', 'MEJA 7', 'Indor 1', 'IN')" :class="isBooked('IN1-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('IN1-07') ? 'bg-gray-500' : ''">M7</span></button>
                </div>
            </div>

            <!-- KM -->
            <div class="col-start-1 col-span-1 row-start-22 row-span-2 area-box bg-fasilitas">
                <div class="fasilitas-text">KM</div>
            </div>

            <!-- SEMI INDOR 3 -->
            <div class="col-start-4 col-span-5 row-start-1 row-span-5 area-box bg-semi-indor">
                <span class="area-title">Semi Indor 3</span>
                <div class="meja-container grid grid-cols-4 grid-rows-2 gap-2 px-4 pb-2">
                    <button @click="openTable('SI3-01', 'MEJA 1', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('SI3-05', 'MEJA 5', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-05') ? 'bg-gray-500' : ''">M5</span></button>
                    <button @click="openTable('SI3-02', 'MEJA 2', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('SI3-06', 'MEJA 6', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-06') ? 'bg-gray-500' : ''">M6</span></button>
                    <button @click="openTable('SI3-03', 'MEJA 3', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-03') ? 'bg-gray-500' : ''">M3</span></button>
                    <button @click="openTable('SI3-07', 'MEJA 7', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-07') ? 'bg-gray-500' : ''">M7</span></button>
                    <button @click="openTable('SI3-04', 'MEJA 4', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-04') ? 'bg-gray-500' : ''">M4</span></button>
                    <button @click="openTable('SI3-08', 'MEJA 8', 'Semi Indor 3', 'SI')" :class="isBooked('SI3-08') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI3-08') ? 'bg-gray-500' : ''">M8</span></button>
                </div>
            </div>

            <!-- OUTDOR 3 -->
            <div class="col-start-4 col-span-5 row-start-6 row-span-2 area-box bg-outdor">
                <span class="area-title">Outdor 3</span>
                <div class="meja-container grid grid-cols-2 grid-rows-1 gap-12 px-12 pb-2">
                    <button @click="openTable('OUT3-01', 'MEJA 1', 'Outdor 3', 'OUT')" :class="isBooked('OUT3-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT3-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('OUT3-02', 'MEJA 2', 'Outdor 3', 'OUT')" :class="isBooked('OUT3-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT3-02') ? 'bg-gray-500' : ''">M2</span></button>
                </div>
            </div>

            <!-- OUTDOR 1 -->
            <div class="col-start-4 col-span-5 row-start-12 row-span-7 area-box bg-outdor">
                <span class="area-title">Outdor 1</span>
                <div class="meja-container grid grid-cols-2 grid-rows-4 gap-x-16 gap-y-2 px-12 pb-2">
                    <button @click="openTable('OUT1-01', 'MEJA 1', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('OUT1-02', 'MEJA 2', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('OUT1-03', 'MEJA 3', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-03') ? 'bg-gray-500' : ''">M3</span></button>
                    <button @click="openTable('OUT1-06', 'MEJA 6', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-06') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-06') ? 'bg-gray-500' : ''">M6</span></button>
                    <button @click="openTable('OUT1-05', 'MEJA 5', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-05') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-05') ? 'bg-gray-500' : ''">M5</span></button>
                    <button @click="openTable('OUT1-07', 'MEJA 7', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-07') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-07') ? 'bg-gray-500' : ''">M7</span></button>
                    <button @click="openTable('OUT1-08', 'MEJA 8', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-08') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-08') ? 'bg-gray-500' : ''">M8</span></button>
                    <button @click="openTable('OUT1-09', 'MEJA 9', 'Outdor 1', 'OUT')" :class="isBooked('OUT1-09') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('OUT1-09') ? 'bg-gray-500' : ''">M9</span></button>
                </div>
            </div>

            <div class="col-start-3 col-span-7 row-start-20 row-span-1 area-box bg-fasilitas">
                <div class="fasilitas-text" style="font-size:0.75rem;">TEMBOK ROASTER PEMISAH</div>
            </div>

            <!-- SEMI INDOR 2 -->
            <div class="col-start-10 col-span-3 row-start-1 row-span-8 area-box bg-semi-indor">
                <span class="area-title">Semi Indor 2</span>
                <div class="meja-container grid grid-cols-1 grid-rows-4 gap-2 px-10 pb-4">
                    <button @click="openTable('SI2-01', 'MEJA 1', 'Semi Indor 2', 'SI')" :class="isBooked('SI2-01') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI2-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('SI2-02', 'MEJA 2', 'Semi Indor 2', 'SI')" :class="isBooked('SI2-02') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI2-02') ? 'bg-gray-500' : ''">M2</span></button>
                    <button @click="openTable('SI2-03', 'MEJA 3', 'Semi Indor 2', 'SI')" :class="isBooked('SI2-03') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI2-03') ? 'bg-gray-500' : ''">M3</span></button>
                    <button @click="openTable('SI2-04', 'MEJA 4', 'Semi Indor 2', 'SI')" :class="isBooked('SI2-04') ? 'opacity-40 grayscale' : ''" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI2-04') ? 'bg-gray-500' : ''">M4</span></button>
                </div>
            </div>

            <!-- SEMI INDOR 1 -->
            <div class="col-start-10 col-span-3 row-start-9 row-span-4 area-box bg-semi-indor">
                <span class="area-title">Semi Indor 1</span>
                <div class="meja-container grid grid-cols-2 grid-rows-3 gap-2 px-2 pb-1">
                    <button @click="openTable('SI1-01', 'MEJA 1', 'Semi Indor 1', 'SI')" :class="isBooked('SI1-01') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-1 row-start-1 row-span-2 h-full"><div class="meja-icon-wrapper"><svg class="meja-icon" style="max-height:80%"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI1-01') ? 'bg-gray-500' : ''">M1</span></button>
                    <button @click="openTable('SI1-02', 'MEJA 2', 'Semi Indor 1', 'SI')" :class="isBooked('SI1-02') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI1-02') ? 'bg-gray-500' : ''" style="font-size:0.5rem">M2</span></button>
                    <button @click="openTable('SI1-03', 'MEJA 3', 'Semi Indor 1', 'SI')" :class="isBooked('SI1-03') ? 'opacity-40 grayscale' : ''" class="meja-btn col-start-2 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" :class="isBooked('SI1-03') ? 'bg-gray-500' : ''" style="font-size:0.5rem">M3</span></button>
                    <div class="col-start-1 col-span-2 row-start-3 bg-[#123F36] flex items-center justify-center text-[#E8DCC4] font-bold text-[0.65rem] tracking-widest rounded shadow-sm">
                        FOTOBOTH
                    </div>
                </div>
            </div>

            <div class="col-start-10 col-span-3 row-start-13 row-span-2 area-box bg-fasilitas"><div class="fasilitas-text">BAR AREA</div></div>
            <div class="col-start-10 col-span-3 row-start-15 row-span-4 area-box bg-fasilitas"><div class="fasilitas-text flex-col">KASIR & <br> KITCHEN AREA</div></div>
            <div class="col-start-1 col-span-8 row-start-22 row-span-7 area-box bg-fasilitas"><div class="fasilitas-text text-xl tracking-widest text-[#123F36]">PARKING AREA</div></div>
            <div class="col-start-9 col-span-4 row-start-21 row-span-8 area-box bg-fasilitas"><div class="fasilitas-text text-lg tracking-wider text-[#123F36]">OFFICE AREA</div></div>

        </div>
    </div>

    <!-- ================= MODAL SPESIFIKASI DINAMIS ================= -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-[#123F36] bg-opacity-60 backdrop-blur-md p-4">
        
        <div @click.away="showModal = false" x-transition class="bg-white w-full max-w-4xl rounded-3xl p-6 md:p-8 shadow-2xl transform transition-all flex flex-col relative overflow-hidden border border-[#E8DCC4]">
            
            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Header Modal -->
            <div class="mb-6 border-b border-[#E8DCC4] pb-4 pr-10 relative flex flex-col items-start">
                <h3 class="text-3xl md:text-4xl font-extrabold text-[#123F36] uppercase tracking-tight">
                    <span x-text="selectedMeja?.nama"></span>
                </h3>
                <div class="flex items-center mt-2">
                    <p class="text-[#123F36] font-bold text-lg" x-text="selectedAreaName"></p>
                    <span class="mx-3 text-gray-300">|</span>
                    <span class="bg-[#123F36] text-[#E8DCC4] px-3 py-1 rounded-lg text-xs font-bold tracking-wider uppercase" x-text="'Maks ' + kapasitas + ' Orang'"></span>
                </div>
            </div>

            <!-- Konten Spesifikasi & Preview Gambar Dinamis -->
            <div class="flex flex-col md:flex-row gap-8 mb-8">
                <div class="w-full md:w-1/2">
                    <div class="relative w-full h-56 md:h-72 rounded-2xl overflow-hidden shadow-md group border border-[#E8DCC4]">
                        <img :src="gambarArea" alt="Preview Cafe" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-in-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#123F36]/90 via-[#123F36]/20 to-transparent"></div>
                        <div class="absolute bottom-5 left-5 text-[#E8DCC4]">
                            <p class="font-extrabold text-2xl drop-shadow-md tracking-wide">Preview Suasana</p>
                            <p class="text-sm font-medium mt-1" x-text="selectedAreaName"></p>
                        </div>
                    </div>
                </div>
                
                <div class="w-full md:w-1/2 flex flex-col justify-center bg-[#F9F7F2] p-6 rounded-2xl border border-[#E8DCC4]">
                    <h4 class="text-gray-500 font-bold text-sm tracking-widest uppercase mb-4">Fasilitas Tersedia</h4>
                    <ul class="space-y-4 text-[#123F36] font-bold">
                        <li class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center mr-4 shadow-sm flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="text-base" x-text="fasilitas_1"></span>
                        </li>
                        <li class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center mr-4 shadow-sm flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="text-base" x-text="fasilitas_2"></span>
                        </li>
                        <li class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-[#123F36] text-[#E8DCC4] flex items-center justify-center mr-4 shadow-sm flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            </div>
                            <span class="text-base" x-text="fasilitas_3"></span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- BARU: KONDISI JIKA MEJA SEDANG MAINTENANCE -->
            <template x-if="isCurrentTableMaintenance">
                <div class="bg-orange-50 border border-orange-200 text-orange-700 p-6 rounded-2xl text-center space-y-2">
                    <p class="font-extrabold text-lg">🛠️ Meja Sedang Maintenance</p>
                    <p class="text-sm">Meja ini sedang dalam perawatan dan belum dapat dipesan. Silakan pilih meja lain.</p>
                </div>
            </template>

            <!-- KONDISI JIKA MEJA SUDAH DIPESAN (BOOKED) -->
            <template x-if="isCurrentTableBooked && !isCurrentTableMaintenance">
                <div class="bg-red-50 border border-red-200 text-red-700 p-6 rounded-2xl text-center space-y-2">
                    <p class="font-extrabold text-lg">⚠️ Meja Tidak Tersedia</p>
                    <p class="text-sm">Meja ini sudah dipesan orang lain pada jam tersebut dan baru akan tersedia kembali pukul <strong x-text="availableAgainTime" class="underline"></strong> WIB (termasuk jeda waktu pembersihan/cleaning <strong>{{ $cleaningBuffer ?? 5 }} menit</strong>).</p>
                </div>
            </template>

            <!-- KONDISI JIKA MEJA TERSEDIA (AVAILABLE) -->
            <template x-if="!isCurrentTableBooked">
                <div class="bg-[#E8DCC4]/40 rounded-2xl p-4 md:p-6 border border-[#E8DCC4]">
                    <form action="{{ route('reservation.storeStep3') }}" method="POST" class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        @csrf
                        <input type="hidden" name="meja_id" :value="selectedMeja?.id">
                        
                        <div class="text-sm">
                            <p class="text-gray-600 font-semibold mb-1">Sudah yakin dengan meja ini?</p>
                            <p class="font-extrabold text-[#123F36] text-2xl" x-text="selectedMeja?.nama + ' - ' + selectedAreaName"></p>
                        </div>
                        
                        <button type="submit" class="w-full sm:w-auto bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-bold py-4 px-10 rounded-xl transition duration-300 shadow-lg flex items-center justify-center text-lg group">
                            Lanjut Pesan Menu
                            <svg class="w-6 h-6 ml-2 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
                </div>
            </template>
            
        </div>
    </div>
</div>
@endsection