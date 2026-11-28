@extends('layouts.app')

@section('content')
<div class="flex flex-col h-full bg-[#F9F7F2] p-2 md:p-6 rounded-3xl">
    
    <div class="flex items-center mb-6">
        <a href="{{ route('reservation.step5') }}" class="p-2 -ml-2 text-[#123F36] hover:opacity-75 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="ml-2">
            <h2 class="text-2xl font-extrabold text-[#123F36] tracking-tight">Konfirmasi Pesanan</h2>
            <p class="text-sm text-gray-600 font-medium">Pastikan jadwal, meja, dan menu sudah benar sebelum bayar DP.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-[#E8DCC4] shadow-sm max-w-3xl mx-auto w-full">
        
        @php
            // Format Tanggal Indonesia (contoh: 13 November 2026)
            $tanggal = session('reservation.tanggal');
            $formattedDate = '';
            if ($tanggal) {
                $dt = new \DateTime($tanggal);
                $months = [
                    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                $formattedDate = $dt->format('d') . ' ' . $months[(int)$dt->format('n')] . ' ' . $dt->format('Y');
            }
        @endphp

        <!-- Summary Tanggal & Meja -->
        <div class="flex items-center justify-between border-b border-[#E8DCC4] pb-4 mb-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Jadwal & Meja</p>
                
                <!-- Format Tanggal & Jam Baru -->
                <p class="text-[#123F36] font-extrabold text-lg mt-1">{{ $formattedDate }}</p>
                <p class="text-sm font-semibold text-gray-600">Jam {{ session('reservation.jam_kedatangan') }} WIB Sampai {{ session('reservation.jam_selesai') }} WIB</p>
                
                <!-- Format Lokasi: Nama Area - Nama Meja -->
                <p class="text-[#123F36] font-medium text-sm mt-1">
                    Lokasi: <span class="font-bold bg-[#E8DCC4] px-2 py-0.5 rounded">
                        {{ isset($meja) && $meja ? ($meja->area->nama_area . ' - ' . $meja->nama_meja) : session('reservation.meja_id') }}
                    </span>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Pemesan</p>
                <p class="text-[#123F36] font-extrabold text-lg mt-1">{{ session('reservation.customer.nama') }}</p>
                <p class="text-[#123F36] font-medium text-sm">{{ session('reservation.customer.whatsapp') }}</p>
            </div>
        </div>

        <!-- Summary Menu -->
        <div class="mb-6">
            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-3">Pesanan Menu</p>
            <div class="bg-[#F9F7F2] rounded-xl p-4 border border-[#E8DCC4]">
                @php
                    $cart = session('reservation.cart', []);
                    $totalPrice = session('reservation.total_price', 0);
                    $dp_amount = $totalPrice * 0.5; // DP 50%
                    $sisa_pelunasan = $totalPrice - $dp_amount; // Sisa di kasir
                @endphp
                
                <ul class="space-y-3 mb-4 border-b border-gray-200 pb-4">
                    @foreach($cart as $item)
                        <li class="flex justify-between items-center">
                            <div>
                                <p class="font-bold text-[#123F36]">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $item['qty'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold text-[#123F36]">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="flex justify-between items-center mb-1">
                    <p class="text-gray-500 font-bold">Total Harga Menu</p>
                    <p class="text-gray-500 font-bold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                </div>
                
                <!-- Keterangan DP 50% -->
                <div class="flex justify-between items-center text-[#123F36] text-lg mb-1">
                    <p class="font-extrabold">Total DP yang harus dibayar (50%)</p>
                    <p class="font-extrabold">Rp {{ number_format($dp_amount, 0, ',', '.') }}</p>
                </div>

                <!-- Keterangan Sisa Pelunasan di Kasir -->
                <div class="flex justify-between items-center text-gray-600 text-sm border-t border-gray-200 pt-2 mt-2">
                    <p class="font-bold">Sisa Pelunasan (Dibayar di Kasir)</p>
                    <p class="font-bold text-[#123F36]">Rp {{ number_format($sisa_pelunasan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('reservation.storeStep6') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-[#E8DCC4] hover:bg-[#D5C6AA] text-[#123F36] font-extrabold py-4 rounded-xl shadow-md transition text-lg flex items-center justify-center">
                Lanjut Pembayaran DP
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </button>
        </form>
    </div>
</div>
@endsection