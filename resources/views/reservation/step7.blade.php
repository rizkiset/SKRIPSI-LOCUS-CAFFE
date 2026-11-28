@extends('layouts.app')

@section('content')
@php
    $dpPercent = (int) ($dpPercentage ?? \App\Models\Setting::getValue('dp_percentage', 50));
    $dpTimeout = (int) ($dpTimeoutMinutes ?? \App\Models\Setting::getValue('dp_timeout_minutes', 15));
    $invoiceId = isset($reservation) ? $reservation->invoice_id : session('reservation.invoice_id', 'INV-' . strtoupper(substr(uniqid(), -5)));
    $totalPrice = isset($reservation) ? $reservation->total_price : session('reservation.total_price', 0);
    $dpAmount = $totalPrice * ($dpPercent / 100);
    
    $snapToken = $snapToken ?? session('reservation.snap_token');
    $clientKey = $clientKey ?? config('services.midtrans.client_key');
    $isProduction = $isProduction ?? (bool) config('services.midtrans.is_production', false);
    $cafeName = $cafeName ?? \App\Models\Setting::getValue('cafe_name', 'Locus Caffe');
    // [PERUBAHAN] Status bayar hanya dari database, tidak lagi dari session
    $isPaidInitial = isset($reservation) && in_array($reservation->status, ['Lunas', 'paid']);
@endphp

<!-- Midtrans Snap Script CDN -->
<script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $clientKey }}"></script>

<!-- AlpineJS untuk timer dan Status Pembayaran -->
<div x-data="paymentGateway()" class="flex flex-col h-full bg-[#F9F7F2] p-2 md:p-6 rounded-3xl items-center justify-center pb-20">
    
    <div class="w-full max-w-md bg-white rounded-3xl p-6 md:p-8 border border-[#E8DCC4] shadow-xl text-center relative overflow-hidden">
        
        <!-- Header & Timer -->
        <h2 class="text-2xl font-extrabold text-[#123F36] mb-1">Pembayaran DP ({{ $dpPercent }}%)</h2>
        <p class="text-sm text-gray-500 mb-4">Selesaikan pembayaran sebelum batas waktu berakhir</p>
        
        <div x-show="!isPaid" class="bg-red-50 text-red-600 font-extrabold text-3xl py-3 rounded-xl mb-6 flex items-center justify-center gap-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span x-text="formatTime(timeLeft)"></span>
        </div>

        <!-- Area Informasi Pembayaran Midtrans Snap -->
        <div x-show="!isPaid" class="border-2 border-dashed border-[#123F36] rounded-2xl p-6 mb-6 bg-gray-50">
            <div class="w-16 h-16 bg-[#123F36] text-[#E8DCC4] rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            </div>
            <p class="font-extrabold text-[#123F36] text-lg">Midtrans Payment Gateway</p>
            <p class="text-sm font-medium text-gray-500">QRIS, Virtual Account, GoPay, Kartu Kredit, dll.</p>
            <p class="text-2xl font-extrabold text-[#123F36] mt-3">
                Rp {{ number_format($dpAmount, 0, ',', '.') }}
            </p>
        </div>

        <!-- TOMBOL BAYAR MIDTRANS SNAP -->
        <button x-show="!isPaid" @click="payWithSnap()" :disabled="isLoading" class="w-full bg-[#123F36] hover:bg-[#1C5348] disabled:opacity-60 text-[#E8DCC4] font-bold py-3.5 rounded-xl mb-3 text-base transition shadow-lg flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span x-text="isLoading ? 'Memuat Pembayaran...' : 'Bayar Sekarang (Midtrans Snap)'"></span>
        </button>

        <!-- [PERUBAHAN] Tombol cek status: memverifikasi ke Midtrans, bukan menandai lunas manual -->
        <button x-show="!isPaid" @click="simulatePayment()" :disabled="isLoading" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 rounded-xl mb-2 text-xs transition">
            <span>Cek Status Pembayaran</span>
        </button>

        <!-- Status Berhasil & Invoice -->
        <div x-show="isPaid" style="display: none;" class="py-8">
            <div class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="text-2xl font-extrabold text-[#123F36] mb-2">Pembayaran Berhasil!</h3>
            <p class="text-gray-500 font-medium mb-6">Terima kasih, reservasi meja Anda telah dikonfirmasi.</p>
            
            <div class="bg-[#F9F7F2] p-4 rounded-xl border border-[#E8DCC4] mb-6 text-left">
                <p class="text-xs text-gray-500 font-bold uppercase">No. Invoice / Pesanan</p>
                <p class="text-lg font-extrabold text-[#123F36]">{{ $invoiceId }}</p>
            </div>

            <!-- Tombol Download Nota PDF Asli -->
            <a href="{{ route('reservation.invoice.download', ['invoiceId' => $invoiceId]) }}" 
               class="w-full bg-[#E8DCC4] hover:bg-[#D5C6AA] text-[#123F36] font-extrabold py-3.5 rounded-xl flex items-center justify-center transition shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Invoice / Nota (PDF)
            </a>

            <a href="{{ route('reservation.step1') }}" class="block mt-4 text-sm text-gray-500 hover:text-[#123F36] underline font-bold">
                Kembali ke Halaman Awal
            </a>
        </div>
    </div>
</div>

<!-- Script Logika Frontend -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('paymentGateway', () => ({
            timeLeft: {{ $dpTimeout }} * 60,
            isPaid: {{ $isPaidInitial ? 'true' : 'false' }},
            isLoading: false,
            timer: null,

            init() {
                this.timer = setInterval(() => {
                    if (this.timeLeft > 0 && !this.isPaid) {
                        this.timeLeft--;
                    } else if (this.timeLeft === 0 && !this.isPaid) {
                        clearInterval(this.timer);
                        alert("Waktu habis! Booking dibatalkan otomatis.");
                        window.location.href = "{{ route('reservation.step1') }}";
                    }
                }, 1000);
            },

            formatTime(seconds) {
                const m = Math.floor(seconds / 60).toString().padStart(2, '0');
                const s = (seconds % 60).toString().padStart(2, '0');
                return `${m}:${s}`;
            },

            payWithSnap() {
                const snapToken = "{{ $snapToken }}";
                if (!snapToken) {
                    alert("Snap Token belum tersedia. Silakan ulangi pemesanan.");
                    return;
                }

                window.snap.pay(snapToken, {
                    onSuccess: (result) => {
                        this.simulatePayment();
                    },
                    onPending: (result) => {
                        console.log("Pending payment:", result);
                        alert("Pembayaran sedang diproses / pending.");
                    },
                    onError: (result) => {
                        console.error("Payment error:", result);
                        alert("Pembayaran gagal!");
                    },
                    onClose: () => {
                        console.log("Customer closed the popup without finishing the payment");
                    }
                });
            },

            // [PERUBAHAN] Status "berhasil" hanya ditampilkan jika server (via Midtrans) mengonfirmasi
            async simulatePayment() {
                this.isLoading = true;
                try {
                    const res = await fetch("{{ route('reservation.confirm_payment') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            invoice_id: "{{ $invoiceId }}"
                        })
                    });
                    const data = await res.json();

                    if (data.success) {
                        this.isPaid = true;
                        clearInterval(this.timer);
                    } else {
                        alert(data.message || 'Pembayaran belum terkonfirmasi');
                    }
                } catch (e) {
                    console.error(e);
                } finally {
                    this.isLoading = false;
                }
            }
        }));
    });
</script>
@endsection