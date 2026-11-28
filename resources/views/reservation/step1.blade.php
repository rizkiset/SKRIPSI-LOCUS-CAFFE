@extends('layouts.app')

@section('content')

<!-- Google Fonts: Playfair Display (Editorial Serif) & Plus Jakarta Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- ================= SVG ASSETS DENAH (DARI STEP 3) ================= -->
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
    html { scroll-behavior: smooth; }
    .font-editorial { font-family: 'Playfair Display', Georgia, serif; }
    .font-sans-clean { font-family: 'Plus Jakarta Sans', sans-serif; }
    .hide-scroll::-webkit-scrollbar { display: none; }
    .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

    /* Styling Denah Caffe (Utuh & Presisi sesuai Step 3) */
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

    /* Header "Locus Caffe - Reservasi & Pre-Order" tetap menempel saat scroll (diaktifkan via script di bawah) */
    .locus-sticky-header { position: sticky !important; top: 0; z-index: 40; }
</style>

<!-- [PERUBAHAN] overflow-hidden -> overflow-clip agar position: sticky tetap bekerja -->
<div class="font-sans-clean bg-[#F9F7F2] text-[#123F36] rounded-3xl overflow-clip border border-[#E8DCC4]/70 shadow-sm">

    <!-- ===================================================================== -->
    <!-- 1. HERO SECTION + FLOATING KARTU ALUR RESERVASI (SESUAI REFERENSI 1)  -->
    <!-- ===================================================================== -->
    <section class="relative bg-[#123F36] text-[#F9F7F2] overflow-hidden">
        <!-- Background Image dengan Tint Hijau Tua -->
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1600&q=80" 
                 alt="Suasana {{ $cafeName ?? 'Locus Caffe' }}" 
                 class="w-full h-full object-cover opacity-20 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-br from-[#0D312A]/95 via-[#123F36]/90 to-[#184E43]/85"></div>
        </div>

        <!-- [PERUBAHAN] max-w-7xl mx-auto -> w-full agar pas dengan frame luar -->
        <div class="relative z-10 w-full px-5 sm:px-8 lg:px-12 py-10 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- KOLOM KIRI: HEADLINE EDITORIAL, CTA & STATISTIK -->
                <div class="lg:col-span-7 flex flex-col justify-between">
                    <div>
                        <!-- Eyebrow + Trigger Login Rahasia (Triple Click) -->
                        <div class="inline-flex items-center gap-2 mb-4 sm:mb-5">
                            <span id="secretLoginTrigger" 
                                  title="Klik 3x untuk akses admin"
                                  class="text-[0.68rem] sm:text-xs font-bold tracking-[0.2em] uppercase text-[#D9B875] cursor-pointer select-none hover:opacity-80 transition">
                                {{ strtoupper($cafeName ?? 'LOCUS CAFFE') }} &bull; CREATIVE SPACE &amp; ARTISAN COFFEE
                            </span>
                        </div>

                        <!-- Judul Utama Serif -->
                        <h1 class="font-editorial text-3xl sm:text-5xl lg:text-[3.4rem] font-bold leading-[1.15] tracking-tight text-white mb-5">
                            Booking Meja & Pre-Order Menu,
                            <span class="block text-[#D9B875] mt-1">tanpa antre di kasir.</span>
                        </h1>

                        <!-- Subheadline -->
                        <p class="text-sm sm:text-base text-[#E8DCC4]/90 leading-relaxed max-w-xl mb-8 font-normal">
                            Pilih meja dari denah kafe secara langsung, susun pre-order menu favorit, lalu kunci reservasi Anda dengan pembayaran DP melalui QRIS dinamis. Invoice digital langsung terbit dan siap ditunjukkan saat tiba.
                        </p>

                        <!-- Tombol Aksi (Pill Style) -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 mb-10 sm:mb-12">
                            <a href="{{ route('reservation.step2') }}" 
                               class="inline-flex items-center justify-center bg-[#F9F7F2] hover:bg-white text-[#123F36] font-extrabold text-sm sm:text-base px-7 py-3.5 rounded-full shadow-lg transition transform hover:-translate-y-0.5">
                                Mulai Reservasi
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                            <a href="#preview-menu" 
                               class="inline-flex items-center justify-center bg-transparent hover:bg-white/10 text-[#F9F7F2] border border-[#E8DCC4]/40 font-semibold text-sm sm:text-base px-7 py-3.5 rounded-full transition">
                                Lihat Menu
                            </a>
                            <a href="#denah-caffe" 
                               class="inline-flex items-center justify-center bg-transparent hover:bg-white/10 text-[#E8DCC4] border border-transparent hover:border-[#E8DCC4]/30 font-semibold text-sm px-4 py-3 rounded-full transition">
                                Lihat Denah
                            </a>
                        </div>
                    </div>

                    <!-- Statistik Bawah Hero -->
                    <div class="grid grid-cols-3 gap-4 sm:gap-8 max-w-md pt-6 border-t border-[#E8DCC4]/20">
                        <div>
                            <p class="text-[0.65rem] sm:text-xs font-bold tracking-widest uppercase text-[#E8DCC4]/70 mb-1">Menu Aktif</p>
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-white">{{ $totalMenus ?? count($dbMenus ?? []) }}</p>
                        </div>
                        <div>
                            <p class="text-[0.65rem] sm:text-xs font-bold tracking-widest uppercase text-[#E8DCC4]/70 mb-1">Meja Tersedia</p>
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-white">{{ $totalMejas ?? count($mejasKeyed ?? []) }}</p>
                        </div>
                        <div>
                            <p class="text-[0.65rem] sm:text-xs font-bold tracking-widest uppercase text-[#E8DCC4]/70 mb-1">Reservasi</p>
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-white">{{ $totalReservations ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: KARTU PUTIH PANDUAN ALUR RESERVASI (7 LANGKAH) -->
                <div class="lg:col-span-5">
                    <div class="bg-white text-[#123F36] rounded-3xl p-6 sm:p-8 shadow-2xl border border-[#E8DCC4]/60">
                        <p class="text-[0.68rem] font-extrabold tracking-[0.18em] uppercase text-[#6B7B75] mb-1">
                            Alur Reservasi
                        </p>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold text-[#123F36] mb-5">
                            7 langkah, cepat &amp; praktis
                        </h2>

                        <!-- Daftar 7 Langkah Sesuai Infografik -->
                        <ol class="space-y-3.5 mb-6">
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Halaman Awal</p>
                                    <p class="text-[0.72rem] text-gray-500">Tinjau informasi kafe, denah ruang, &amp; katalog menu</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Jadwal Kunjungan</p>
                                    <p class="text-[0.72rem] text-gray-500">Pilih tanggal, bulan, tahun, jam kedatangan &amp; selesai</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Pilih Area &amp; Meja</p>
                                    <p class="text-[0.72rem] text-gray-500">Denah interaktif utuh beserta detail spesifikasi ruangan</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">4</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Pre-order Menu</p>
                                    <p class="text-[0.72rem] text-gray-500">Pilih hidangan, jumlah porsi, &amp; catatan pesanan</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">5</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Data Pemesan &amp; Aturan DP</p>
                                    <p class="text-[0.72rem] text-gray-500">Isi Nama &amp; WhatsApp (<span class="text-red-600 font-semibold">DP maksimal 15 menit</span> atau otomatis batal)</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">6</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">Konfirmasi Pesanan</p>
                                    <p class="text-[0.72rem] text-gray-500">Cek ulang ringkasan tanggal, meja, &amp; daftar menu</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-[#E3ECE9] text-[#123F36] font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">7</span>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#123F36] leading-snug">QRIS Dinamis &amp; Invoice</p>
                                    <p class="text-[0.72rem] text-gray-500">Bayar via QRIS, cek status, &amp; download nota reservasi</p>
                                </div>
                            </li>
                        </ol>

                        <a href="{{ route('reservation.step2') }}" 
                           class="w-full inline-flex items-center justify-center bg-[#123F36] hover:bg-[#1C5348] text-[#F9F7F2] font-bold text-sm sm:text-base py-3.5 px-6 rounded-full shadow-md transition">
                            Mulai dari Langkah 1
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
<!-- ===================================================================== -->
<!-- GALERI SUASANA & RUANG CAFFE (BENTO GALLERY + LIGHTBOX)               -->
<!-- ===================================================================== -->
<!-- [PERUBAHAN] max-w-7xl mx-auto -> w-full -->
<section id="galeri-suasana" x-data="cafeGallery()" class="w-full px-5 sm:px-8 lg:px-12 py-12 sm:py-16 lg:py-20 border-b border-[#E8DCC4]">
    
    <!-- Header Editorial -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 sm:mb-10">
        <div class="max-w-2xl">
            <p class="text-[0.7rem] font-extrabold tracking-[0.2em] uppercase text-[#6B7B75] mb-2">
                Galeri Ruang &amp; Suasana
            </p>
            <h2 class="font-editorial text-3xl sm:text-4xl font-bold text-[#123F36] leading-tight">
                Temukan sudut favorit untuk bekerja atau bersantai
            </h2>
        </div>

        <!-- Filter Tipe Suasana -->
        <div class="flex items-center gap-2 overflow-x-auto hide-scroll pb-1">
            <button type="button" @click="filterType = 'all'"
                :class="filterType === 'all' ? 'bg-[#123F36] text-[#F9F7F2] border-[#123F36]' : 'bg-white text-[#123F36] border-[#E8DCC4] hover:bg-[#E8DCC4]/40'"
                class="px-4 py-2 rounded-full border text-xs font-bold whitespace-nowrap transition">
                Semua Area
            </button>
            <button type="button" @click="filterType = 'IN'"
                :class="filterType === 'IN' ? 'bg-[#123F36] text-[#F9F7F2] border-[#123F36]' : 'bg-white text-[#123F36] border-[#E8DCC4] hover:bg-[#E8DCC4]/40'"
                class="px-4 py-2 rounded-full border text-xs font-bold whitespace-nowrap transition">
                Indoor AC
            </button>
            <button type="button" @click="filterType = 'SI'"
                :class="filterType === 'SI' ? 'bg-[#123F36] text-[#F9F7F2] border-[#123F36]' : 'bg-white text-[#123F36] border-[#E8DCC4] hover:bg-[#E8DCC4]/40'"
                class="px-4 py-2 rounded-full border text-xs font-bold whitespace-nowrap transition">
                Semi Indoor
            </button>
            <button type="button" @click="filterType = 'OUT'"
                :class="filterType === 'OUT' ? 'bg-[#123F36] text-[#F9F7F2] border-[#123F36]' : 'bg-white text-[#123F36] border-[#E8DCC4] hover:bg-[#E8DCC4]/40'"
                class="px-4 py-2 rounded-full border text-xs font-bold whitespace-nowrap transition">
                Outdoor
            </button>
        </div>
    </div>

    <!-- BENTO GALLERY GRID (Responsif: 1 kolom HP, 2 kolom Tablet, 12 kolom Asimetris Desktop) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 sm:gap-6">
        <template x-for="(area, index) in filteredAreas" :key="area.kode_area || index">
            <div @click="openLightbox(index)"
                 :class="getBentoSpan(index)"
                 class="group relative rounded-3xl overflow-hidden bg-[#123F36] border border-[#E8DCC4] shadow-sm cursor-pointer min-h-[260px] sm:min-h-[300px] lg:min-h-[340px]">
                
                <!-- Foto Area -->
                <img :src="getAreaImage(area)" 
                     :alt="area.nama_area" 
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                
                <!-- Gradient Overlay Gelap di Bawah agar Teks Terbaca Jelas -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#0D312A]/95 via-[#123F36]/30 to-transparent"></div>

                <!-- Badge Kategori Atas Kiri & Ikon Zoom Atas Kanan -->
                <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                    <span class="bg-[#F9F7F2]/95 backdrop-blur-sm text-[#123F36] text-[0.65rem] font-extrabold uppercase tracking-widest px-3 py-1.5 rounded-full shadow-sm"
                          x-text="getAreaBadge(area.kode_area)">
                    </span>
                    <span class="w-9 h-9 rounded-full bg-white/20 backdrop-blur-md text-white flex items-center justify-center opacity-80 group-hover:opacity-100 group-hover:bg-[#F9F7F2] group-hover:text-[#123F36] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                    </span>
                </div>

                <!-- Info Area & Fasilitas di Bagian Bawah Foto -->
                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-6 text-[#F9F7F2]">
                    <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-white mb-2" x-text="area.nama_area"></h3>
                    
                    <div class="flex flex-wrap gap-1.5">
                        <template x-if="area.fasilitas_1">
                            <span class="text-[0.7rem] font-medium bg-white/15 backdrop-blur-sm text-[#E8DCC4] px-2.5 py-1 rounded-lg border border-white/10" x-text="area.fasilitas_1"></span>
                        </template>
                        <template x-if="area.fasilitas_2">
                            <span class="text-[0.7rem] font-medium bg-white/15 backdrop-blur-sm text-[#E8DCC4] px-2.5 py-1 rounded-lg border border-white/10" x-text="area.fasilitas_2"></span>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Fallback jika Admin belum mengisi data Area di database -->
    <template x-if="filteredAreas.length === 0">
        <div class="bg-white border border-[#E8DCC4] rounded-3xl p-10 text-center text-gray-500 text-sm">
            Belum ada data foto area pada kategori ini.
        </div>
    </template>

    <!-- LIGHTBOX MODAL GALERI (FULL PREVIEW + NEXT/PREV) -->
    <div x-show="lightboxOpen" style="display: none;" 
         @keydown.escape.window="lightboxOpen = false"
         @keydown.arrow-right.window="nextSlide()"
         @keydown.arrow-left.window="prevSlide()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#0D312A]/90 backdrop-blur-md p-3 sm:p-6">
        
        <div @click.away="lightboxOpen = false" x-transition class="bg-white w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl border border-[#E8DCC4] relative flex flex-col md:flex-row">
            
            <!-- Tombol Tutup -->
            <button type="button" @click="lightboxOpen = false" class="absolute top-4 right-4 z-20 bg-white/90 hover:bg-white text-[#123F36] p-2 rounded-full shadow-md transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <template x-if="currentArea">
                <div class="w-full flex flex-col md:flex-row">
                    <!-- Kolom Foto Besar + Navigasi Slide -->
                    <div class="relative w-full md:w-3/5 h-64 sm:h-80 md:h-[440px] bg-[#123F36]">
                        <img :src="getAreaImage(currentArea)" :alt="currentArea.nama_area" class="w-full h-full object-cover">
                        
                        <!-- Tombol Prev / Next -->
                        <button type="button" @click="prevSlide()" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#123F36] flex items-center justify-center shadow-md transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button type="button" @click="nextSlide()" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#123F36] flex items-center justify-center shadow-md transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-3 right-3 bg-[#123F36]/80 text-[#F9F7F2] text-xs font-bold px-3 py-1 rounded-full">
                            <span x-text="activeIndex + 1"></span> / <span x-text="filteredAreas.length"></span>
                        </div>
                    </div>

                    <!-- Kolom Detail Fasilitas & Aksi -->
                    <div class="w-full md:w-2/5 p-6 sm:p-8 flex flex-col justify-between bg-[#F9F7F2]">
                        <div>
                            <span class="inline-block text-[0.65rem] font-extrabold uppercase tracking-widest bg-[#E8DCC4] text-[#123F36] px-3 py-1 rounded-full mb-2"
                                  x-text="getAreaBadge(currentArea.kode_area)"></span>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-[#123F36] mb-4" x-text="currentArea.nama_area"></h3>

                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#6B7B75] mb-3">Fasilitas Unggulan</p>
                            <ul class="space-y-2.5 text-sm font-semibold text-[#123F36] mb-6">
                                <li class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-[#123F36]"></span>
                                    <span x-text="currentArea.fasilitas_1 || 'Sirkulasi Udara Nyaman'"></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-[#123F36]"></span>
                                    <span x-text="currentArea.fasilitas_2 || 'Colokan Listrik Tersedia'"></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-[#123F36]"></span>
                                    <span x-text="currentArea.fasilitas_3 || 'Kursi Ergonomis'"></span>
                                </li>
                            </ul>
                        </div>

                        <div class="space-y-2.5">
                            <a href="{{ route('reservation.step2') }}" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#F9F7F2] font-bold py-3 px-5 rounded-full text-sm flex items-center justify-center shadow transition">
                                Reservasi Area Ini
                            </a>
                            <a href="#denah-caffe" @click="lightboxOpen = false" class="w-full bg-white hover:bg-[#E8DCC4]/50 text-[#123F36] border border-[#E8DCC4] font-bold py-2.5 px-5 rounded-full text-xs flex items-center justify-center transition">
                                Lihat Posisi di Denah &darr;
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>


    <!-- ===================================================================== -->
    <!-- 2. DENAH INTERAKTIF CAFFE UTUH (SESUAI STEP 3 & REFERENSI BAWAH HERO) -->
    <!-- ===================================================================== -->
    <!-- [PERUBAHAN] max-w-7xl mx-auto -> w-full -->
    <section id="denah-caffe" x-data="{ 
        showModal: false, 
        selectedMeja: null,
        selectedAreaName: '',
        kapasitas: 4,
        gambarArea: '',
        fasilitas_1: '',
        fasilitas_2: '',
        fasilitas_3: '',
        
        dbAreas: @js($areas ?? []),
        dbMejas: @js($mejasKeyed ?? []),

        openTable(kodeMeja, namaMejaDefault, namaAreaDefault, kodeAreaGroup) {
            let meja = this.dbMejas[kodeMeja];
            let areaKey = Object.keys(this.dbAreas).find(k => kodeMeja.startsWith(k)) || kodeAreaGroup;
            let area = this.dbAreas[areaKey] || this.dbAreas[kodeAreaGroup];

            let mejaId = meja ? meja.id : kodeMeja;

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
    }" class="w-full px-5 sm:px-8 lg:px-12 py-12 sm:py-16 lg:py-20 border-b border-[#E8DCC4]">

        <!-- Header Editorial 2 Kolom (Sesuai Bagian Bawah Gambar 1) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-end mb-8 sm:mb-10">
            <div class="lg:col-span-6">
                <p class="text-[0.7rem] font-extrabold tracking-[0.2em] uppercase text-[#6B7B75] mb-2">
                    Area Kafe
                </p>
                <h2 class="font-editorial text-3xl sm:text-4xl font-bold text-[#123F36] leading-tight">
                    Pilih suasana, bukan cuma meja
                </h2>
            </div>
            <div class="lg:col-span-6">
                <p class="text-sm text-gray-600 leading-relaxed">
                    Setiap meja memiliki kapasitas dan posisi asli pada denah—jadi yang Anda pilih itulah yang Anda dapatkan. Klik ikon meja mana saja untuk melihat preview foto ruangan dan fasilitasnya.
                </p>
            </div>
        </div>

        <!-- Bar Legenda + Petunjuk Geser di Layar HP -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-[#123F36]">
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-[#E8DCC4]">
                    <span class="w-3 h-3 rounded-full bg-[#E3ECE9] border border-[#123F36]"></span> Indoor
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-[#E8DCC4]">
                    <span class="w-3 h-3 rounded-full bg-[#E8DCC4] border border-[#C4B18B]"></span> Semi Indoor
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-[#E8DCC4]">
                    <span class="w-3 h-3 rounded-full bg-[#F7E8C8] border border-[#D9B875]"></span> Outdoor
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-[#E8DCC4]">
                    <span class="w-3 h-3 rounded-full bg-[#EAE6DF] border border-[#BDB5A6]"></span> Fasilitas
                </span>
            </div>

            <!-- Indikator Scroll Horizontal khusus Mobile/Tablet -->
            <div class="lg:hidden inline-flex items-center gap-1.5 text-xs font-semibold text-[#123F36] bg-[#E8DCC4]/60 px-3 py-1.5 rounded-full self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Geser denah ke samping untuk melihat seluruh area
            </div>
        </div>

        <!-- MAIN MAP CONTAINER (UTUH SESUAI STEP 3, FLEXIBLE OVERFLOW DI SEMUA DEVICE) -->
        <div class="bg-white border border-[#E8DCC4] rounded-3xl p-4 sm:p-6 md:p-8 relative overflow-x-auto shadow-sm">
            <div class="relative min-w-[950px] lg:min-w-[1000px] h-[1350px] lg:h-[1400px] grid grid-cols-12 gap-3" style="grid-template-rows: repeat(28, minmax(0, 1fr));">
                
                <!-- Kompas Arah Mata Angin -->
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
                    <span class="area-title">Indor 3 &amp; 4</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-4 gap-1">
                        <button type="button" @click="openTable('IN34-01', 'MEJA 1', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('IN34-02', 'MEJA 2', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('IN34-03', 'MEJA 3', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
                        <button type="button" @click="openTable('IN34-05', 'MEJA 5', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-1 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M5</span></button>
                        <button type="button" @click="openTable('IN34-06', 'MEJA 6', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-2 row-start-3"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M6</span></button>
                        <button type="button" @click="openTable('IN34-07', 'MEJA 7', 'Indor 3 & 4', 'IN')" class="meja-btn col-start-1 row-start-4"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M7</span></button>
                    </div>
                </div>

                <!-- INDOR 2 -->
                <div class="col-start-1 col-span-2 row-start-6 row-span-3 area-box bg-indor">
                    <span class="area-title">Indor 2</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-2 gap-1 px-1 pb-1">
                        <button type="button" @click="openTable('IN2-01', 'MEJA 1', 'Indor 2', 'IN')" class="meja-btn col-start-1 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('IN2-02', 'MEJA 2', 'Indor 2', 'IN')" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('IN2-03', 'MEJA 3', 'Indor 2', 'IN')" class="meja-btn col-start-1 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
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
                        <button type="button" @click="openTable('OUT2-01', 'MEJA 1', 'Outdor 2', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('OUT2-02', 'MEJA 2', 'Outdor 2', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                    </div>
                </div>

                <!-- INDOR 1 -->
                <div class="col-start-1 col-span-2 row-start-17 row-span-4 area-box bg-indor">
                    <span class="area-title">Indor 1</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-4 gap-1">
                        <button type="button" @click="openTable('IN1-01', 'MEJA 1', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('IN1-02', 'MEJA 2', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('IN1-03', 'MEJA 3', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
                        <button type="button" @click="openTable('IN1-04', 'MEJA 4', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M4</span></button>
                        <button type="button" @click="openTable('IN1-05', 'MEJA 5', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M5</span></button>
                        <button type="button" @click="openTable('IN1-06', 'MEJA 6', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M6</span></button>
                        <button type="button" @click="openTable('IN1-07', 'MEJA 7', 'Indor 1', 'IN')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M7</span></button>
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
                        <button type="button" @click="openTable('SI3-01', 'MEJA 1', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('SI3-05', 'MEJA 5', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M5</span></button>
                        <button type="button" @click="openTable('SI3-02', 'MEJA 2', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('SI3-06', 'MEJA 6', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M6</span></button>
                        <button type="button" @click="openTable('SI3-03', 'MEJA 3', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
                        <button type="button" @click="openTable('SI3-07', 'MEJA 7', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M7</span></button>
                        <button type="button" @click="openTable('SI3-04', 'MEJA 4', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M4</span></button>
                        <button type="button" @click="openTable('SI3-08', 'MEJA 8', 'Semi Indor 3', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M8</span></button>
                    </div>
                </div>

                <!-- OUTDOR 3 -->
                <div class="col-start-4 col-span-5 row-start-6 row-span-2 area-box bg-outdor">
                    <span class="area-title">Outdor 3</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-1 gap-12 px-12 pb-2">
                        <button type="button" @click="openTable('OUT3-01', 'MEJA 1', 'Outdor 3', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('OUT3-02', 'MEJA 2', 'Outdor 3', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                    </div>
                </div>

                <!-- OUTDOR 1 -->
                <div class="col-start-4 col-span-5 row-start-12 row-span-7 area-box bg-outdor">
                    <span class="area-title">Outdor 1</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-4 gap-x-16 gap-y-2 px-12 pb-2">
                        <button type="button" @click="openTable('OUT1-01', 'MEJA 1', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('OUT1-02', 'MEJA 2', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('OUT1-03', 'MEJA 3', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
                        <button type="button" @click="openTable('OUT1-06', 'MEJA 6', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M6</span></button>
                        <button type="button" @click="openTable('OUT1-05', 'MEJA 5', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M5</span></button>
                        <button type="button" @click="openTable('OUT1-07', 'MEJA 7', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M7</span></button>
                        <button type="button" @click="openTable('OUT1-08', 'MEJA 8', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M8</span></button>
                        <button type="button" @click="openTable('OUT1-09', 'MEJA 9', 'Outdor 1', 'OUT')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M9</span></button>
                    </div>
                </div>

                <!-- TEMBOK ROASTER PEMISAH -->
                <div class="col-start-3 col-span-7 row-start-20 row-span-1 area-box bg-fasilitas">
                    <div class="fasilitas-text" style="font-size:0.75rem;">TEMBOK ROASTER PEMISAH</div>
                </div>

                <!-- SEMI INDOR 2 -->
                <div class="col-start-10 col-span-3 row-start-1 row-span-8 area-box bg-semi-indor">
                    <span class="area-title">Semi Indor 2</span>
                    <div class="meja-container grid grid-cols-1 grid-rows-4 gap-2 px-10 pb-4">
                        <button type="button" @click="openTable('SI2-01', 'MEJA 1', 'Semi Indor 2', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('SI2-02', 'MEJA 2', 'Semi Indor 2', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M2</span></button>
                        <button type="button" @click="openTable('SI2-03', 'MEJA 3', 'Semi Indor 2', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M3</span></button>
                        <button type="button" @click="openTable('SI2-04', 'MEJA 4', 'Semi Indor 2', 'SI')" class="meja-btn"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label">M4</span></button>
                    </div>
                </div>

                <!-- SEMI INDOR 1 -->
                <div class="col-start-10 col-span-3 row-start-9 row-span-4 area-box bg-semi-indor">
                    <span class="area-title">Semi Indor 1</span>
                    <div class="meja-container grid grid-cols-2 grid-rows-3 gap-2 px-2 pb-1">
                        <button type="button" @click="openTable('SI1-01', 'MEJA 1', 'Semi Indor 1', 'SI')" class="meja-btn col-start-1 row-start-1 row-span-2 h-full"><div class="meja-icon-wrapper"><svg class="meja-icon" style="max-height:80%"><use href="#icon-table"></use></svg></div><span class="meja-label">M1</span></button>
                        <button type="button" @click="openTable('SI1-02', 'MEJA 2', 'Semi Indor 1', 'SI')" class="meja-btn col-start-2 row-start-1"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" style="font-size:0.5rem">M2</span></button>
                        <button type="button" @click="openTable('SI1-03', 'MEJA 3', 'Semi Indor 1', 'SI')" class="meja-btn col-start-2 row-start-2"><div class="meja-icon-wrapper"><svg class="meja-icon"><use href="#icon-table"></use></svg></div><span class="meja-label" style="font-size:0.5rem">M3</span></button>
                        <div class="col-start-1 col-span-2 row-start-3 bg-[#123F36] flex items-center justify-center text-[#E8DCC4] font-bold text-[0.65rem] tracking-widest rounded shadow-sm">
                            FOTOBOTH
                        </div>
                    </div>
                </div>

                <!-- FASILITAS UMUM -->
                <div class="col-start-10 col-span-3 row-start-13 row-span-2 area-box bg-fasilitas"><div class="fasilitas-text">BAR AREA</div></div>
                <div class="col-start-10 col-span-3 row-start-15 row-span-4 area-box bg-fasilitas"><div class="fasilitas-text flex-col">KASIR &amp; <br> KITCHEN AREA</div></div>
                <div class="col-start-1 col-span-8 row-start-22 row-span-7 area-box bg-fasilitas"><div class="fasilitas-text text-xl tracking-widest text-[#123F36]">PARKING AREA</div></div>
                <div class="col-start-9 col-span-4 row-start-21 row-span-8 area-box bg-fasilitas"><div class="fasilitas-text text-lg tracking-wider text-[#123F36]">OFFICE AREA</div></div>

            </div>
        </div>

        <!-- MODAL SPESIFIKASI MEJA & AREA (RESPONSIVE) -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#123F36]/70 backdrop-blur-sm p-3 sm:p-4">
            <div @click.away="showModal = false" x-transition class="bg-white w-full max-w-3xl max-h-[92vh] overflow-y-auto rounded-3xl p-5 sm:p-8 shadow-2xl relative border border-[#E8DCC4]">
                
                <button type="button" @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-[#123F36] bg-[#F9F7F2] p-2 rounded-full transition z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <!-- Header Modal -->
                <div class="mb-5 border-b border-[#E8DCC4] pb-4 pr-10">
                    <span class="text-[0.65rem] font-extrabold uppercase tracking-widest text-[#6B7B75]">Detail Spesifikasi Ruangan</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-[#123F36] mt-0.5">
                        <span x-text="selectedMeja?.nama"></span> &mdash; <span x-text="selectedAreaName"></span>
                    </h3>
                    <div class="mt-2">
                        <span class="inline-block bg-[#123F36] text-[#E8DCC4] px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase" x-text="'Kapasitas Maks ' + kapasitas + ' Orang'"></span>
                    </div>
                </div>

                <!-- Konten Spesifikasi & Preview Gambar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative h-52 sm:h-64 rounded-2xl overflow-hidden shadow-sm border border-[#E8DCC4]">
                        <img :src="gambarArea" alt="Preview Area" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#123F36]/85 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-[#F9F7F2]">
                            <p class="font-editorial font-bold text-lg">Suasana Area</p>
                            <p class="text-xs text-[#E8DCC4]" x-text="selectedAreaName"></p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col justify-center bg-[#F9F7F2] p-5 rounded-2xl border border-[#E8DCC4]">
                        <h4 class="text-xs font-extrabold tracking-widest uppercase text-[#6B7B75] mb-3.5">Fasilitas Area</h4>
                        <ul class="space-y-3 text-[#123F36] font-semibold text-sm">
                            <li class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span x-text="fasilitas_1"></span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </span>
                                <span x-text="fasilitas_2"></span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#123F36] text-[#E8DCC4] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                </span>
                                <span x-text="fasilitas_3"></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Aksi ke Step 2 -->
                <div class="bg-[#E8DCC4]/40 rounded-2xl p-4 sm:p-5 border border-[#E8DCC4] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-center sm:text-left">
                        <p class="text-sm font-bold text-[#123F36]">Tertarik dengan <span x-text="selectedMeja?.nama"></span>?</p>
                        <p class="text-xs text-gray-600 mt-0.5">Tentukan tanggal &amp; jam kedatangan terlebih dahulu untuk mengunci meja ini.</p>
                    </div>
                    <a href="{{ route('reservation.step2') }}" class="w-full sm:w-auto bg-[#123F36] hover:bg-[#1C5348] text-[#F9F7F2] font-bold py-3 px-7 rounded-full transition shadow-md flex items-center justify-center text-sm whitespace-nowrap">
                        Cek Jadwal &amp; Reservasi
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- 3. MENU ANDALAN / PREVIEW INPUTAN ADMIN (SESUAI REFERENSI GAMBAR 2)   -->
    <!-- ===================================================================== -->
    <!-- [PERUBAHAN] max-w-7xl mx-auto -> w-full -->
    <section id="preview-menu" x-data="menuPreviewLanding()" class="w-full px-5 sm:px-8 lg:px-12 py-12 sm:py-16 lg:py-20">
        
        <!-- Header Editorial (Sesuai Gambar 2) -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
            <div>
                <p class="text-[0.7rem] font-extrabold tracking-[0.2em] uppercase text-[#6B7B75] mb-2">
                    Menu Andalan
                </p>
                <h2 class="font-editorial text-3xl sm:text-4xl font-bold text-[#123F36] leading-tight">
                    Disiapkan setelah Anda tiba
                </h2>
            </div>

            <button type="button" @click="activeCategory = 'all'" 
                    class="self-start sm:self-auto text-xs sm:text-sm font-bold text-[#123F36] underline underline-offset-4 hover:opacity-75 transition">
                Lihat seluruh katalog (<span x-text="menus.length"></span>)
            </button>
        </div>

        <!-- Filter Kategori (Horizontal Scrollable di Mobile) -->
        <div class="flex items-center gap-2.5 overflow-x-auto hide-scroll mb-8 pb-1">
            <template x-for="kat in categories" :key="kat.id">
                <button type="button" @click="activeCategory = kat.id" 
                    :class="activeCategory === kat.id 
                        ? 'bg-[#123F36] text-[#F9F7F2] border-[#123F36] shadow-sm' 
                        : 'bg-white text-[#123F36] border-[#E8DCC4] hover:bg-[#E8DCC4]/40'"
                    class="px-5 py-2 rounded-full border font-bold text-xs sm:text-sm whitespace-nowrap transition-all">
                    <span x-text="kat.name"></span>
                </button>
            </template>
        </div>

        <!-- Grid Kartu Menu Editorial (1 Kolom HP, 2 Kolom Tablet, 3 Kolom Desktop sesuai Gambar 2) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <template x-for="menu in filteredMenus" :key="menu.id">
                <article @click="openMenuDetail(menu)" 
                         class="cursor-pointer bg-white rounded-2xl overflow-hidden border border-[#E8DCC4]/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex flex-col group">
                    
                    <!-- Foto Menu -->
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#EAE6DF]">
                        <img :src="menu.image" :alt="menu.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        
                        <!-- Badge Keterangan Promo / Tersedia -->
                        <template x-if="menu.keterangan">
                            <span class="absolute top-3 right-3 bg-[#123F36] text-[#E8DCC4] text-[0.65rem] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full shadow">
                                <span x-text="menu.keterangan"></span>
                            </span>
                        </template>
                    </div>
                    
                    <!-- Konten Kartu (Gaya Minimalis Gambar 2) -->
                    <div class="p-5 sm:p-6 flex flex-col flex-grow">
                        <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.15em] text-[#6B7B75] mb-1.5" x-text="menu.category_name"></p>
                        <h3 class="font-editorial text-xl font-bold text-[#123F36] leading-snug mb-2 group-hover:text-[#1C5348] transition" x-text="menu.name"></h3>
                        <p class="text-xs sm:text-sm text-gray-500 line-clamp-2 leading-relaxed mb-4 flex-grow" x-text="menu.description || 'Racikan spesial dari dapur & bar {{ addslashes($cafeName ?? 'Locus Caffe') }}.'"></p>
                        
                        <div class="pt-3 border-t border-[#F9F7F2] flex items-center justify-between">
                            <span class="font-extrabold text-[#123F36] text-base sm:text-lg" x-text="formatRupiah(menu.price)"></span>
                            <span class="text-xs font-bold text-[#6B7B75] group-hover:text-[#123F36] transition">
                                Detail &rarr;
                            </span>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <!-- Tampilan Kosong -->
        <template x-if="filteredMenus.length === 0">
            <div class="flex flex-col items-center justify-center py-14 text-gray-400 bg-white rounded-2xl border border-[#E8DCC4]">
                <p class="font-bold text-sm text-[#123F36]">Belum ada menu pada kategori ini.</p>
            </div>
        </template>

        <!-- Bottom CTA Banner -->
        <div class="mt-14 bg-[#123F36] rounded-3xl p-6 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 text-[#F9F7F2]">
            <div class="text-center md:text-left max-w-xl">
                <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-[#D9B875] mb-1.5">Siap Berkunjung?</p>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold mb-2">Kunci meja favorit &amp; pre-order menu sekarang</h3>
                <p class="text-xs sm:text-sm text-[#E8DCC4]/85">Tanpa antre di kasir, hidangan langsung disiapkan begitu Anda tiba di lokasi.</p>
            </div>
            <a href="{{ route('reservation.step2') }}" class="w-full md:w-auto bg-[#F9F7F2] hover:bg-white text-[#123F36] font-extrabold text-sm sm:text-base py-3.5 px-8 rounded-full shadow-lg transition flex items-center justify-center whitespace-nowrap">
                Mulai Reservasi
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <!-- MODAL DETAIL PRODUK MENU (RESPONSIVE) -->
        <div x-show="selectedMenu !== null" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#123F36]/70 backdrop-blur-sm p-4">
            <div @click.away="selectedMenu = null" x-transition class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl overflow-hidden shadow-2xl border border-[#E8DCC4] relative">
                <button type="button" @click="selectedMenu = null" class="absolute top-4 right-4 z-10 bg-white/90 hover:bg-white text-[#123F36] p-2 rounded-full shadow-md transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <template x-if="selectedMenu">
                    <div>
                        <div class="relative aspect-[4/3] bg-[#EAE6DF]">
                            <img :src="selectedMenu.image" :alt="selectedMenu.name" class="w-full h-full object-cover">
                            <template x-if="selectedMenu.keterangan">
                                <span class="absolute bottom-3 left-4 bg-[#123F36] text-[#E8DCC4] text-xs font-bold px-3 py-1 rounded-full shadow" x-text="selectedMenu.keterangan"></span>
                            </template>
                        </div>

                        <div class="p-6 sm:p-7">
                            <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.15em] text-[#6B7B75] mb-1" x-text="selectedMenu.category_name"></p>
                            <h3 class="font-editorial text-2xl font-bold text-[#123F36] mb-1" x-text="selectedMenu.name"></h3>
                            <p class="text-lg font-extrabold text-[#1C5348] mb-4" x-text="formatRupiah(selectedMenu.price)"></p>
                            <p class="text-sm text-gray-600 leading-relaxed mb-6" x-text="selectedMenu.description || 'Hidangan spesial racikan {{ addslashes($cafeName ?? 'Locus Caffe') }}.'"></p>

                            <a href="{{ route('reservation.step2') }}" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#F9F7F2] font-bold py-3.5 px-6 rounded-full transition flex items-center justify-center text-sm sm:text-base">
                                Pesan Menu Ini via Reservasi
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

</div>

<!-- ================= SCRIPT ALPINE & SECRET ADMIN LOGIN ================= -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menuPreviewLanding', () => ({
            activeCategory: 'all',
            selectedMenu: null,
            categories: @js($dbCategories ?? []),
            menus: @js($dbMenus ?? []),

            get filteredMenus() {
                if (this.activeCategory === 'all') return this.menus;
                return this.menus.filter(menu => menu.category === this.activeCategory);
            },
            openMenuDetail(menu) {
                this.selectedMenu = menu;
            },
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            }
        }));

        Alpine.data('cafeGallery', () => ({
            filterType: 'all',
            lightboxOpen: false,
            activeIndex: 0,
            rawAreas: Object.values(@js($areas ?? [])),

            get filteredAreas() {
                if (this.filterType === 'all') return this.rawAreas;
                return this.rawAreas.filter(a => (a.kode_area || '').toUpperCase().startsWith(this.filterType));
            },
            get currentArea() {
                return this.filteredAreas[this.activeIndex] || null;
            },
            getBentoSpan(index) {
                // Pola Bento Grid: baris pertama 7 + 5 kolom, baris berikutnya 4 + 4 + 4 kolom
                const mod = index % 5;
                if (mod === 0) return 'lg:col-span-7';
                if (mod === 1) return 'lg:col-span-5';
                return 'lg:col-span-4';
            },
            getAreaBadge(kode) {
                const k = (kode || '').toUpperCase();
                if (k.startsWith('IN')) return 'Indoor Area';
                if (k.startsWith('SI')) return 'Semi Indoor';
                if (k.startsWith('OUT')) return 'Outdoor Area';
                return 'Area Kafe';
            },
            getAreaImage(area) {
                if (area && area.gambar) return '/storage/' + area.gambar;
                const k = (area?.kode_area || '').toUpperCase();
                if (k.startsWith('IN')) return 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80';
                if (k.startsWith('OUT')) return 'https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?auto=format&fit=crop&w=900&q=80';
                return 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=900&q=80';
            },
            openLightbox(index) {
                this.activeIndex = index;
                this.lightboxOpen = true;
            },
            nextSlide() {
                if (this.filteredAreas.length === 0) return;
                this.activeIndex = (this.activeIndex + 1) % this.filteredAreas.length;
            },
            prevSlide() {
                if (this.filteredAreas.length === 0) return;
                this.activeIndex = (this.activeIndex - 1 + this.filteredAreas.length) % this.filteredAreas.length;
            }
        }));

    });

    document.addEventListener("DOMContentLoaded", function() {
        const triggerBtn = document.getElementById("secretLoginTrigger");
        let clickCount = 0;
        let clickTimer;

        if (triggerBtn) {
            triggerBtn.addEventListener("click", function() {
                clickCount++;
                if (clickCount === 1) {
                    clickTimer = setTimeout(function() {
                        clickCount = 0;
                    }, 1000);
                }
                if (clickCount === 3) {
                    clearTimeout(clickTimer);
                    clickCount = 0;
                    triggerBtn.style.opacity = '0.5';
                    window.location.href = "{{ url('/admin/login') }}"; 
                }
            });
        }
    });    

    /* ===== [BARU] Header "Locus Caffe - Reservasi & Pre-Order" menempel saat scroll ===== */
    document.addEventListener("DOMContentLoaded", function () {
        const content = document.querySelector('.font-sans-clean.bg-\\[\\#F9F7F2\\]');

        // 1) Cari elemen header di layout (teks mengandung "Pre-Order", di luar konten halaman ini)
        let target = null;
        const candidates = document.querySelectorAll('header, nav');
        candidates.forEach(function (el) {
            if (target) return;
            if (content && content.contains(el)) return;
            if (/pre-?order/i.test(el.textContent || '')) target = el;
        });

        if (!target) {
            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
            let node;
            while ((node = walker.nextNode())) {
                const p = node.parentElement;
                if (!p || (content && content.contains(p))) continue;
                if (['SCRIPT', 'STYLE'].includes(p.tagName)) continue;
                if (/Reservasi\s*&\s*Pre-?Order/i.test(node.textContent)) {
                    target = p.closest('header, nav') || p;
                    break;
                }
            }
        }
        if (!target) return;

        // 2) Naik ke elemen paling atas yang parent-nya lebih tinggi darinya (supaya sticky punya ruang gerak)
        let stickyEl = target;
        while (
            stickyEl.parentElement &&
            stickyEl.parentElement !== document.body &&
            stickyEl.parentElement.offsetHeight <= stickyEl.offsetHeight + 4
        ) {
            stickyEl = stickyEl.parentElement;
        }

        // 3) Pastikan header punya background agar konten tidak tembus saat menempel
        const bg = getComputedStyle(stickyEl).backgroundColor;
        if (bg === 'rgba(0, 0, 0, 0)' || bg === 'transparent') {
            stickyEl.style.backgroundColor = getComputedStyle(document.body).backgroundColor !== 'rgba(0, 0, 0, 0)'
                ? getComputedStyle(document.body).backgroundColor
                : '#F9F7F2';
        }
        stickyEl.classList.add('locus-sticky-header');

        // 4) Ancestor dengan overflow:hidden menggagalkan sticky -> ganti ke overflow:clip (tampilan tetap sama)
        let parent = stickyEl.parentElement;
        while (parent && parent !== document.documentElement) {
            const cs = getComputedStyle(parent);
            if (cs.overflowX === 'hidden') parent.style.overflowX = 'clip';
            if (cs.overflowY === 'hidden') parent.style.overflowY = 'clip';
            parent = parent.parentElement;
        }
    });
</script>

@endsection