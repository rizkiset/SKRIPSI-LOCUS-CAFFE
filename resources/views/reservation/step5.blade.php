@extends('layouts.app')

@section('content')
<div class="flex flex-col h-full bg-[#F9F7F2] p-2 md:p-6 rounded-3xl">
    
    <div class="flex items-center mb-6">
        <a href="{{ route('reservation.step4') }}" class="p-2 -ml-2 text-[#123F36] hover:opacity-75 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="ml-2">
            <h2 class="text-2xl font-extrabold text-[#123F36] tracking-tight">Data Pemesan</h2>
            <p class="text-sm text-gray-600 font-medium">Lengkapi data diri Anda untuk keperluan reservasi.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-[#E8DCC4] shadow-sm max-w-2xl mx-auto w-full">
        
        <!-- Peringatan Aturan DP (Sesuai Infografik) -->
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6">
            <div class="flex">
                <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <!-- <p class="text-sm font-bold">
                    Perhatian: Proses Pembayaran DP (Down Payment) memiliki batas waktu 15 Menit. Jika DP tidak masuk dalam waktu tersebut, maka booking otomatis dibatalkan.
                </p> -->
            </div>
        </div>

        <form action="{{ route('reservation.storeStep5') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-bold text-[#123F36] mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#123F36]">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-[#123F36] mb-1">Nomor WhatsApp</label>
                <input type="number" name="whatsapp" required class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#123F36]">
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123F36] mb-1">Catatan Tambahan (Keterangan)</label>
                <textarea name="catatan" rows="3" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#123F36]" placeholder="Contoh: Butuh asbak, acara ulang tahun, dll..."></textarea>
            </div>

            <button type="submit" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-4 rounded-xl shadow-md transition text-lg mt-4">
                Lanjut Cek Pesanan
            </button>
        </form>
    </div>
</div>
@endsection