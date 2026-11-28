<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reservasi - Locus Caffe Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
        .card-surface { background: #fff; border: 2px solid #E8DCC4; border-radius: 1.25rem; }
        .label-mono { font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }
    </style>
</head>
@php
    use Illuminate\Support\Facades\Route;
    use Carbon\Carbon;

    $pdfRouteName = Route::has('admin.cetak') ? 'admin.cetak' : null;

    $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');

    $statusBadge = function ($status) {
        return match ($status) {
            'Lunas'       => 'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]',
            'Menunggu DP' => 'border-[#F0DDA8] bg-[#FBF3D9] text-[#8A6A00]',
            'Batal', 'Dibatalkan', 'Kedaluwarsa', 'Expired' => 'border-[#E9B8B0] bg-[#FBE6E2] text-[#9B2C1F]',
            default       => 'border-[#E8DCC4] bg-[#F9F7F2] text-gray-500',
        };
    };

    $opStatusBadge = function ($opStatus) {
        return match ($opStatus) {
            'Diterima Operasional' => 'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]',
            'Menunggu Konfirmasi'  => 'border-[#F0DDA8] bg-[#FBF3D9] text-[#8A6A00]',
            default                => 'border-[#E8DCC4] bg-[#F9F7F2] text-gray-500',
        };
    };

    $namaMeja = fn ($r) => $r->meja?->kode_meja ?? $r->meja?->nama_meja ?? ($r->meja_id ?: '-');
@endphp
<body x-data="{ sidebarOpen: false }" class="text-gray-800">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR ADMIN -->
        @include('admin.partials.sidebar')

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F9F7F2]">

            <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex flex-wrap items-center justify-between gap-2 z-10 shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123F36]">Daftar Reservasi</h2>
                        <p class="text-xs font-medium text-gray-500">{{ now()->translatedFormat('l, j F Y') }}</p>
                    </div>
                </div>

                <!-- Info Konfigurasi WA Pengirim & Penerima (Dari Super Admin) -->
                <div class="text-xs bg-[#F9F7F2] border border-[#E8DCC4] px-3 py-1.5 rounded-xl flex items-center gap-3">
                    <span>Pengirim: <strong class="text-[#123F36]">{{ $waMarketing ?: 'Belum diset' }}</strong></span>
                    <span class="text-gray-300">|</span>
                    <span>Penerima Ops: <strong class="text-[#123F36]">{{ $waOperasional ?: 'Belum diset' }}</strong></span>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-6">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-bold flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
                    </div>
                @endif

{{-- ===== Daftar Reservasi Terkini + Serah Terima PDF ke Operasional ===== --}}
<div id="daftar-reservasi" class="card-surface p-5" data-testid="dashboard-recent-reservations">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <h2 class="text-lg font-extrabold text-[#123F36]">Daftar Reservasi Terkini</h2>

        <form method="GET" action="{{ route('admin.reservasi.index') }}" class="flex flex-wrap items-center gap-2" data-testid="reservation-search-form">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau no. WhatsApp..."
                   class="w-full sm:w-60 rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
            <input type="date" name="tanggal" value="{{ $tglCari }}"
                   class="rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
            <button type="submit" class="rounded-xl bg-[#123F36] px-4 py-2 text-sm font-bold text-[#E8DCC4] transition hover:bg-[#1C5348]">Cari</button>
            <a href="{{ route('admin.reservasi.index') }}" class="rounded-xl border border-[#E8DCC4] px-4 py-2 text-sm font-bold text-[#123F36] transition hover:bg-[#F9F7F2]" data-testid="reservation-search-reset">Reset</a>
        </form>
    </div>
    @if ($sedangCari)
        <p class="mt-2 text-xs text-gray-500">Menampilkan {{ $recentReservations->count() }} hasil pencarian.</p>
    @endif

    {{-- Kontainer Pembungkus dengan Scroll Vertikal Maksimal ~8 Baris & Header Sticky --}}
    <div class="mt-3 max-h-[480px] overflow-y-auto overflow-x-auto rounded-xl border border-[#E8DCC4]">
        <table class="w-full text-sm border-collapse">
            <thead class="bg-[#F9F7F2] sticky top-0 z-10 shadow-sm">
                <tr class="border-b border-[#E8DCC4] text-left text-xs text-gray-500">
                    <th class="py-3 px-3">Invoice</th>
                    <th class="px-3">Pemesan</th>
                    <th class="px-3">Tanggal &amp; Jam</th>
                    <th class="px-3">Meja</th>
                    <th class="px-3 text-right">Total</th>
                    <th class="px-3">Pembayaran DP</th>
                    <th class="px-3">Validasi Operasional</th>
                    <th class="px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8DCC4] bg-white">
                @forelse ($recentReservations as $r)
                    @php
                        $opStatus   = $r->operational_status ?? 'Belum Dikirim';
                        $tglLabel   = $r->tanggal ? Carbon::parse($r->tanggal)->translatedFormat('j M Y') : '-';
                        $pdfLink    = route('operational.pdf', $r->operational_token);
                        $confirmUrl = route('operational.confirm.show', $r->operational_token);

                        $pesanWa = "Halo *{$namaPicOperasional}*,\n"
                            . "Berikut diserahkan *PDF Invoice & Work Order* dari *{$namaPicMarketing}* (WA: {$waMarketing}):\n\n"
                            . "• Invoice: *{$r->invoice_id}*\n"
                            . "• Pemesan: *{$r->nama_pemesan}*\n"
                            . "• Jadwal: *{$tglLabel}* ({$r->jam_kedatangan} - {$r->jam_selesai} WIB)\n"
                            . "• Meja: *{$namaMeja($r)}*\n\n"
                            . "📄 *Unduh PDF Invoice & Work Order:*\n{$pdfLink}\n\n"
                            . "✅ *Klik Konfirmasi Terima Orderan:*\n{$confirmUrl}";

                        $waOpsUrl = $waOperasional
                            ? 'https://wa.me/' . preg_replace('/\D/', '', $waOperasional) . '?text=' . rawurlencode($pesanWa)
                            : null;
                    @endphp
                    <tr data-testid="recent-reservation-{{ $r->invoice_id }}" class="hover:bg-gray-50/50 transition">
                        <td class="py-3 px-3 font-mono text-xs">{{ $r->invoice_id }}</td>
                        <td class="px-3">
                            <span class="block font-bold">{{ $r->nama_pemesan }}</span>
                            @if (!empty($r->whatsapp))
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $r->whatsapp)) }}" target="_blank" rel="noopener" class="text-[11px] text-[#123F36] underline">{{ $r->whatsapp }}</a>
                            @endif
                        </td>
                        <td class="px-3 text-xs">
                            {{ $tglLabel }}<br>
                            <span class="text-gray-500">{{ $r->jam_kedatangan }} - {{ $r->jam_selesai }}</span>
                        </td>
                        <td class="px-3">{{ $namaMeja($r) }}</td>
                        <td class="px-3 text-right tabular-nums">{{ $rupiah($r->total_price) }}</td>
                        <td class="px-3"><span class="rounded-full border px-2 py-0.5 text-[11px] {{ $statusBadge($r->status) }}">{{ $r->status }}</span></td>
                        <td class="px-3">
                            <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $opStatusBadge($opStatus) }}">
                                {{ $opStatus }}
                            </span>
                            @if($opStatus === 'Diterima Operasional' && $r->operational_pic_name)
                                <span class="block text-[10px] text-gray-500 mt-0.5">
                                    PIC: {{ $r->operational_pic_name }} ({{ $r->operational_accepted_at?->format('H:i') }})
                                </span>
                            @endif
                        </td>
                        <td class="px-3 text-right space-y-1">
                            @if ($pdfRouteName)
                                <div>
                                    <a href="{{ route($pdfRouteName, $r->id) }}" class="text-xs font-bold text-[#123F36] underline">Unduh PDF</a>
                                </div>
                            @endif

                            @if ($r->status === 'Lunas')
                                @if ($opStatus === 'Diterima Operasional')
                                    <span class="inline-block text-[11px] font-bold text-green-700 bg-green-50 border border-green-200 px-2.5 py-0.5 rounded-lg">
                                        ✓ Tervalidasi Ops
                                    </span>
                                @elseif ($waOpsUrl)
                                    <form action="{{ route('admin.kirimOperasional', $r->id) }}" method="POST" class="inline-block"
                                          onsubmit="window.open('{{ $waOpsUrl }}', '_blank');">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-extrabold bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] px-2.5 py-1 rounded-lg transition">
                                            {{ $opStatus === 'Menunggu Konfirmasi' ? 'Kirim Ulang WA' : 'Kirim WA Ops' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="block text-[10px] text-red-600 font-bold">Set WA Ops di Super Admin</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-6 text-center text-gray-500">{{ $sedangCari ? 'Tidak ada reservasi yang cocok dengan pencarian.' : 'Belum ada reservasi.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

            </div>
        </main>
    </div>

</body>
</html>