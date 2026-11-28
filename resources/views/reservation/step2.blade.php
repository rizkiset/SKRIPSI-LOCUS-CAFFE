@extends('layouts.app')

@section('content')
<style>
    /* Perluas area klik ikon kalender bawaan browser hingga menutupi seluruh kotak tanggal */
    .tanggal-klik-penuh { position: absolute; }
    .tanggal-klik-penuh::-webkit-calendar-picker-indicator {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        width: 100%; height: 100%;
        margin: 0; padding: 0;
        cursor: pointer;
        opacity: 0;
    }
</style>

<div class="h-full flex flex-col justify-center max-w-2xl mx-auto"
     x-data="{
        tanggalPilihan: '{{ old('tanggal', session('reservation.tanggal')) }}',
        jamMulai: '{{ old('jam_kedatangan', session('reservation.jam_kedatangan')) }}',
        jamSelesai: '{{ old('jam_selesai', session('reservation.jam_selesai')) }}',
        jamBuka: '{{ $jamBuka }}',
        jamTutup: '{{ $jamTutup }}',

        toMenit(jam) {
            if (!jam) return null;
            const [h, m] = jam.split(':').map(Number);
            return h * 60 + m;
        },

        get durasiMenit() {
            const a = this.toMenit(this.jamMulai);
            const b = this.toMenit(this.jamSelesai);
            if (a === null || b === null) return null;
            return b - a;
        },

        get durasiText() {
            const d = this.durasiMenit;
            if (d === null || d <= 0) return '';
            const jam = Math.floor(d / 60);
            const menit = d % 60;
            let teks = [];
            if (jam > 0) teks.push(jam + ' jam');
            if (menit > 0) teks.push(menit + ' menit');
            return teks.join(' ');
        },

        get pesanError() {
            const a = this.toMenit(this.jamMulai);
            const b = this.toMenit(this.jamSelesai);
            const buka = this.toMenit(this.jamBuka);
            const tutup = this.toMenit(this.jamTutup);

            if (a !== null && (a < buka || a >= tutup)) {
                return 'Jam kedatangan harus di dalam jam operasional (' + this.jamBuka + ' - ' + this.jamTutup + ').';
            }
            if (b !== null && (b > tutup || b <= buka)) {
                return 'Jam selesai harus di dalam jam operasional (' + this.jamBuka + ' - ' + this.jamTutup + ').';
            }
            if (this.durasiMenit !== null && this.durasiMenit <= 0) {
                return 'Jam selesai harus setelah jam kedatangan.';
            }
            return '';
        },

        get valid() {
            return this.tanggalPilihan && this.jamMulai && this.jamSelesai && !this.pesanError;
        }
     }">

    <!-- Header -->
    <div class="flex items-center mb-8">
        <a href="{{ route('reservation.step1') }}" class="p-2 -ml-2 text-gray-400 hover:text-emerald-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 ml-2">Tentukan Waktu</h2>
    </div>

    <!-- Info Jam Operasional -->
    <div class="flex items-center gap-3 bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] px-4 py-3 rounded-xl mb-6 text-sm md:text-base">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span>Jam operasional kafe: <strong>{{ $jamBuka }} - {{ $jamTutup }}</strong></span>
    </div>

    <!-- SESI BERHASIL -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm md:text-base">
            {{ session('success') }}
        </div>
    @endif

    <!-- SESI GAGAL / VALIDASI ERROR -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm md:text-base">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservation.storeStep2') }}" method="POST" class="space-y-6 md:space-y-8">
        @csrf

        <!-- Input Tanggal dengan Format Teks Ramah Dibaca -->
        <div>
            <label class="block text-sm md:text-base font-medium text-gray-700 mb-2">Pilih Tanggal Kedatangan</label>

            <div class="relative">
                <!-- Input Date Asli (transparan di atas kotak; seluruh areanya membuka kalender) -->
                <input type="date" name="tanggal" required
                       min="{{ date('Y-m-d') }}"
                       x-model="tanggalPilihan"
                       x-ref="tanggalInput"
                       @click="try { $refs.tanggalInput.showPicker() } catch (e) {}"
                       class="tanggal-klik-penuh inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                <!-- Kotak Tampilan Visual yang Diinginkan (Format: 10 November 2026) -->
                <div class="w-full bg-white border border-gray-300 rounded-xl shadow-sm px-4 py-3 md:py-4 flex items-center justify-between text-gray-700">
                    <span x-text="tanggalPilihan ? new Date(tanggalPilihan).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : 'Pilih Tanggal Kedatangan...'"
                          :class="tanggalPilihan ? 'text-gray-800 font-semibold' : 'text-gray-400'">
                    </span>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Grid untuk Jam Kedatangan & Selesai (2 Kolom di Desktop) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm md:text-base font-medium text-gray-700 mb-2">Jam Kedatangan</label>
                <input type="time" name="jam_kedatangan" required
                       x-model="jamMulai"
                       min="{{ $jamBuka }}" max="{{ $jamTutup }}"
                       class="w-full border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 px-4 py-3 md:py-4 transition-all text-gray-700">
            </div>

            <div>
                <label class="block text-sm md:text-base font-medium text-gray-700 mb-2">Jam Selesai</label>
                <input type="time" name="jam_selesai" required
                       x-model="jamSelesai"
                       :min="jamMulai || jamBuka" max="{{ $jamTutup }}"
                       class="w-full border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 px-4 py-3 md:py-4 transition-all text-gray-700">
            </div>
        </div>

        <!-- Keterangan Durasi Waktu yang Dipesan -->
        <div x-show="durasiText && !pesanError" x-cloak style="display: none;"
             class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm md:text-base">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>Durasi pesanan: <strong x-text="durasiText"></strong></span>
        </div>

        <!-- Pesan Error Jam (Sisi Klien) -->
        <div x-show="pesanError" x-cloak style="display: none;"
             class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm md:text-base">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span x-text="pesanError"></span>
        </div>

        <!-- Tombol Submit -->
        <div class="pt-4">
            <button type="submit"
                    :disabled="!valid"
                    :class="valid ? 'hover:bg-emerald-700' : 'opacity-50 cursor-not-allowed'"
                    class="w-full bg-emerald-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 shadow-lg shadow-emerald-200 text-lg md:text-xl">
                Lanjut Pilih Meja
            </button>
        </div>
    </form>
</div>
@endsection