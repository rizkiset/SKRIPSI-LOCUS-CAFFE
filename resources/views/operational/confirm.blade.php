<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Penerimaan Order - {{ $reservation->invoice_id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
    </style>
</head>
<body class="min-h-screen py-6 px-4 text-gray-800 flex items-center justify-center">

    <div class="w-full max-w-xl bg-white border-2 border-[#E8DCC4] rounded-3xl shadow-xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-[#123F36] p-6 text-[#E8DCC4]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-widest text-[#E8DCC4]/75">Locus Caffe · Validasi Operasional</p>
                    <h1 class="text-2xl font-extrabold text-white mt-1">{{ $reservation->invoice_id }}</h1>
                </div>
                @if($reservation->operational_status === 'Diterima Operasional')
                    <span class="bg-green-500 text-white text-xs font-extrabold px-3 py-1.5 rounded-full">DITERIMA</span>
                @else
                    <span class="bg-yellow-400 text-[#123F36] text-xs font-extrabold px-3 py-1.5 rounded-full">MENUNGGU KONFIRMASI</span>
                @endif
            </div>
            <p class="text-xs text-[#E8DCC4]/80 mt-2">
                Diserahkan oleh: <strong class="text-white">{{ $namaPicMarketing }}</strong> (WA: {{ $waMarketing }})
            </p>
            <div class="mt-4">
                <a href="{{ route('operational.pdf', $reservation->operational_token) }}"
                   class="inline-flex items-center gap-2 bg-[#E8DCC4] hover:bg-white text-[#123F36] font-extrabold text-xs px-4 py-2 rounded-xl shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Unduh File PDF Invoice &amp; Work Order
                </a>
            </div>
        </div>

        <div class="p-6 space-y-5">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-2xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl text-sm font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Detail Jadwal & Meja -->
            <div class="bg-[#F9F7F2] border border-[#E8DCC4] rounded-2xl p-4 grid grid-cols-2 gap-3 text-sm">
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase">Nama Pemesan</p>
                    <p class="font-extrabold text-[#123F36]">{{ $reservation->nama_pemesan }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase">Lokasi &amp; Meja</p>
                    <p class="font-extrabold text-[#123F36]">
                        {{ $meja ? ($meja->nama_meja . ' (' . ($meja->area->nama_area ?? '-') . ')') : $reservation->meja_id }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase">Tanggal Reservasi</p>
                    <p class="font-bold text-[#123F36]">{{ \Carbon\Carbon::parse($reservation->tanggal)->translatedFormat('l, j F Y') }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase">Jam Kedatangan</p>
                    <p class="font-extrabold text-[#123F36]">{{ $reservation->jam_kedatangan }} - {{ $reservation->jam_selesai }} WIB</p>
                </div>
                @if($reservation->catatan)
                    <div class="col-span-2 pt-2 border-t border-[#E8DCC4]">
                        <p class="text-[11px] font-bold text-gray-500 uppercase">Catatan Customer</p>
                        <p class="font-bold text-amber-800">{{ $reservation->catatan }}</p>
                    </div>
                @endif
            </div>

            <!-- Daftar Pre-Order Menu -->
            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-2">Daftar Menu Pre-Order (Siapkan Sesuai Jadwal)</h2>
                <div class="border border-[#E8DCC4] rounded-2xl divide-y divide-[#E8DCC4] overflow-hidden">
                    @forelse($menus as $item)
                        <div class="p-3.5 flex items-center justify-between bg-white">
                            <div>
                                <p class="font-extrabold text-[#123F36] text-sm">{{ is_array($item) ? ($item['name'] ?? '-') : '-' }}</p>
                                <p class="text-xs text-gray-500">Rp {{ number_format(is_array($item) ? ($item['price'] ?? 0) : 0, 0, ',', '.') }} / porsi</p>
                            </div>
                            <span class="bg-[#123F36] text-[#E8DCC4] font-extrabold text-xs px-3 py-1 rounded-full">
                                {{ is_array($item) ? ($item['qty'] ?? 1) : 1 }}x
                            </span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-sm text-gray-500">Tidak ada item pre-order menu.</div>
                    @endforelse
                </div>
            </div>

            <!-- Status / Form Konfirmasi -->
            @if($reservation->operational_status === 'Diterima Operasional')
                <div class="bg-[#EAF5EE] border-2 border-[#CFE6D8] rounded-2xl p-5 text-center space-y-1">
                    <p class="text-base font-extrabold text-[#123F36]">Orderan Sudah Divalidasi Operasional</p>
                    <p class="text-xs text-gray-700">
                        Diterima oleh: <strong>{{ $reservation->operational_pic_name }}</strong>
                    </p>
                    <p class="text-xs text-gray-500">
                        Waktu konfirmasi: {{ $reservation->operational_accepted_at?->translatedFormat('j M Y, H:i') }} WIB
                    </p>
                </div>
            @else
                <form action="{{ route('operational.confirm.store', $reservation->operational_token) }}" method="POST" class="bg-[#E8DCC4]/40 border border-[#E8DCC4] rounded-2xl p-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#123F36] mb-1.5">
                            Nama Staf Operasional Penerima (Bar / Kitchen / Kasir)
                        </label>
                        <input type="text" name="operational_pic_name" required
                               value="{{ old('operational_pic_name') }}"
                               placeholder="Ketik nama Anda (Contoh: Andi - Barista)"
                               class="w-full bg-white border border-[#E8DCC4] rounded-xl px-4 py-2.5 text-sm font-bold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                    </div>

                    <button type="submit" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-3.5 px-6 rounded-xl shadow-lg transition text-sm">
                        Konfirmasi PDF &amp; Pesanan Diterima
                    </button>
                </form>
            @endif
        </div>
    </div>

</body>
</html>