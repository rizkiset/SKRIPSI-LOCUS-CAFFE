<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Locus Caffe Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F7F2; }
        .card-surface { background: #fff; border: 2px solid #E8DCC4; border-radius: 1.25rem; }
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $statusBadge = fn ($s) => match ($s) {
        'Lunas'       => 'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]',
        'Lunas Penuh' => 'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]',
        'DP Dibayar'  => 'border-[#CFDDF0] bg-[#EAF1FB] text-[#1E4E8C]',
        'Menunggu DP' => 'border-[#F0DDA8] bg-[#FBF3D9] text-[#8A6A00]',
        'Batal', 'Dibatalkan', 'Kedaluwarsa', 'Expired', 'DP Hangus' => 'border-[#E9B8B0] bg-[#FBE6E2] text-[#9B2C1F]',
        default       => 'border-[#E8DCC4] bg-[#F9F7F2] text-gray-500',
    };

    $tone = fn ($t) => match ($t) {
        'green'  => 'text-[#123F36]',
        'yellow' => 'text-[#8A6A00]',
        'red'    => 'text-[#9B2C1F]',
        default  => 'text-gray-800',
    };

    $alignClass = fn ($a) => match ($a) {
        'right'  => 'text-right tabular-nums',
        'center' => 'text-center',
        default  => 'text-left',
    };

    // Bekukan parameter filter aktif agar hasil cetak PDF 100% identik dengan layar
    $pdfUrl = route('admin.laporan.cetak', [
        'preset' => 'custom',
        'dari'   => $filter['dari']->toDateString(),
        'sampai' => $filter['sampai']->toDateString(),
        'jenis'  => $filter['jenis'],
        'status' => $filter['jenis'] === 'keuangan' ? '' : $filter['status'],
        'waktu'  => $filter['waktu'],
        'grafik' => $filter['grafik'],
    ]);

    $show = $laporan['show'];
    $fin  = $laporan['fin'] ?? null;
@endphp
<body x-data="{ sidebarOpen: false }" class="text-gray-800">

<div class="flex h-screen overflow-hidden">

    @include('admin.partials.sidebar')

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F9F7F2]">

        <header class="bg-white border-b border-[#E8DCC4] p-4 lg:px-8 flex items-center justify-between gap-2 z-10 shadow-sm">
            <div class="flex items-center">
                <button @click="sidebarOpen = true" class="lg:hidden text-[#123F36] mr-4 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-[#123F36]">Laporan</h2>
                    <p class="text-xs font-medium text-gray-500">Rekap reservasi, menu, dan keuangan Locus Caffe.</p>
                </div>
            </div>

            <a href="{{ $pdfUrl }}" class="inline-flex items-center gap-2 rounded-xl bg-[#123F36] px-4 py-2 text-sm font-bold text-[#E8DCC4] transition hover:bg-[#1C5348]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4"></path></svg>
                Unduh PDF
            </a>
        </header>

        <div class="flex-1 overflow-y-auto p-4 lg:p-6 space-y-5">

            {{-- ===== PANEL FILTER ===== --}}
            <form method="GET" action="{{ route('admin.laporan.index') }}"
                  x-ref="filterForm"
                  x-data="{
                      preset: '{{ $filter['preset'] }}',
                      jenis: '{{ $filter['jenis'] }}',
                      status: '{{ $filter['status'] }}'
                  }"
                  class="card-surface p-5 space-y-4">

                <input type="hidden" name="preset" :value="preset">

                {{-- Preset Periode Cepat --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 text-xs font-bold text-gray-500">Periode cepat:</span>
                    @foreach ($presetList as $key => $label)
                        <button type="button"
                                @click="preset = '{{ $key }}'; $nextTick(() => $refs.filterForm.submit())"
                                :class="preset === '{{ $key }}' ? 'bg-[#123F36] text-[#E8DCC4] border-[#123F36]' : 'bg-[#F9F7F2] text-[#123F36] border-[#E8DCC4] hover:bg-white'"
                                class="rounded-xl border px-3 py-1.5 text-xs font-bold transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Rentang Tanggal & Kategori Laporan --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold text-gray-500">Dari tanggal</span>
                        <input type="date" name="dari" value="{{ $filter['dari']->toDateString() }}" @change="preset = 'custom'"
                               class="w-full rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-xs font-bold text-gray-500">Sampai tanggal</span>
                        <input type="date" name="sampai" value="{{ $filter['sampai']->toDateString() }}" @change="preset = 'custom'"
                               class="w-full rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-xs font-bold text-gray-500">Jenis laporan</span>
                        <select name="jenis" x-model="jenis"
                                @change="if (jenis === 'keuangan') { status = ''; } $nextTick(() => $refs.filterForm.submit())"
                                class="w-full rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm font-semibold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                            @foreach ($jenisList as $key => $label)
                                <option value="{{ $key }}" @selected($filter['jenis'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1 flex items-center justify-between text-xs font-bold text-gray-500">
                            <span>Status pembayaran</span>
                            <span x-show="jenis === 'keuangan'" x-cloak class="text-[10px] font-normal text-amber-700">(Otomatis Lunas/DP)</span>
                        </span>
                        <select name="status" x-model="status"
                                :disabled="jenis === 'keuangan'"
                                @change="$nextTick(() => $refs.filterForm.submit())"
                                class="w-full rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm font-semibold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36] disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400">
                            @foreach ($statusList as $key => $label)
                                <option value="{{ $key }}" @selected($filter['status'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    {{-- Acuan waktu (khusus laporan keuangan) --}}
                    <label class="block" x-show="jenis === 'keuangan'" x-cloak>
                        <span class="mb-1 block text-xs font-bold text-gray-500">Acuan waktu</span>
                        <select name="waktu" :disabled="jenis !== 'keuangan'"
                                @change="$nextTick(() => $refs.filterForm.submit())"
                                class="w-full rounded-xl border border-[#E8DCC4] bg-[#F9F7F2] px-3 py-2 text-sm font-semibold text-[#123F36] focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                            <option value="pembayaran" @selected($filter['waktu'] === 'pembayaran')>Tanggal pembayaran masuk (tutup buku)</option>
                            <option value="kedatangan" @selected($filter['waktu'] === 'kedatangan')>Tanggal kedatangan tamu (rekonsiliasi)</option>
                        </select>
                    </label>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <button type="submit" class="rounded-xl bg-[#123F36] px-4 py-2 text-sm font-bold text-[#E8DCC4] transition hover:bg-[#1C5348]">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="rounded-xl border border-[#E8DCC4] px-4 py-2 text-sm font-bold text-[#123F36] transition hover:bg-[#F9F7F2]">
                        Reset
                    </a>
                    <p class="ml-auto text-xs font-medium text-gray-500">{{ $laporan['basis'] }}</p>
                </div>
            </form>

            {{-- ===== RINGKASAN (KPI) ===== --}}
            <section>
                <div class="mb-3">
                    <h3 class="text-lg font-extrabold text-[#123F36]">{{ $laporan['judul'] }}</h3>
                    <p class="text-xs text-gray-500">Periode {{ $laporan['periode'] }} &middot; {{ $laporan['status_label'] }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 {{ count($laporan['kpi']) % 4 === 0 ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }}">
                    @foreach ($laporan['kpi'] as $k)
                        <div class="card-surface p-4">
                            <p class="text-xs font-bold text-gray-500">{{ $k['label'] }}</p>
                            <div class="mt-1 flex flex-wrap items-baseline gap-x-3 gap-y-0.5">
                                <p class="min-w-0 break-words text-2xl font-extrabold {{ $tone($k['tone'] ?? 'default') }}">{{ $k['value'] }}</p>
                                @if (!empty($k['sub']))
                                    <p class="min-w-0 break-words text-sm font-semibold text-gray-600">{{ $k['sub'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- ===== JAM TERSIBUK + HARI RAMAI + MEJA FAVORIT (reservasi) | MENU TERLARIS (menu) ===== --}}
            @if ($show['peak'] || $show['top'])
            <div class="grid gap-5 {{ $show['peak'] ? 'md:grid-cols-2 xl:grid-cols-3' : 'grid-cols-1' }}">
                @if ($show['peak'])
                <div class="card-surface p-5" data-testid="laporan-peak-hours">
                    <h2 class="text-lg font-extrabold text-[#123F36]">Jam Reservasi Tersibuk</h2>
                    <p class="text-[11px] text-gray-500">Periode {{ $laporan['periode'] }}, berdasarkan jam kedatangan</p>
                    <div class="mt-3 space-y-1.5">
                        @forelse ($peakHours as $hour => $count)
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-12 shrink-0 tabular-nums text-gray-500">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00</span>
                                <div class="h-4 flex-1 rounded bg-[#F9F7F2]">
                                    <div class="h-4 rounded bg-[#123F36]/80" style="width: {{ max(3, $count / $peakMax * 100) }}%"></div>
                                </div>
                                <span class="w-6 text-right tabular-nums font-bold">{{ $count }}</span>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-gray-500">Belum ada data pada periode ini.</p>
                        @endforelse
                    </div>
                </div>
                @endif
                @if ($show['hari'])
                    <div class="card-surface p-5" data-testid="laporan-hari-ramai">
                        <h2 class="text-lg font-extrabold text-[#123F36]">Hari Paling Ramai</h2>
                        <p class="text-[11px] text-gray-500">Periode {{ $laporan['periode'] }}, reservasi per hari (Senin - Minggu)</p>
                        <div class="mt-3 space-y-1.5">
                            @foreach ($laporan['extra']['hari'] as $h)
                                @php $isTop = $h['jumlah'] > 0 && $h['nama'] === $laporan['extra']['hariTop']; @endphp
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="w-14 shrink-0 {{ $isTop ? 'font-extrabold text-[#123F36]' : 'text-gray-500' }}">{{ $h['nama'] }}</span>
                                    <div class="h-4 flex-1 rounded bg-[#F9F7F2]">
                                        <div class="h-4 rounded {{ $isTop ? 'bg-[#123F36]' : 'bg-[#123F36]/50' }}" style="width: {{ $h['jumlah'] > 0 ? max(3, $h['jumlah'] / $laporan['extra']['hariMax'] * 100) : 0 }}%"></div>
                                    </div>
                                    <span class="w-6 text-right tabular-nums font-bold">{{ $h['jumlah'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($show['meja'])
                    <div class="card-surface p-5" data-testid="laporan-meja-favorit">
                        <h2 class="text-lg font-extrabold text-[#123F36]">Meja Favorit</h2>
                        <p class="text-[11px] text-gray-500">Seluruh meja &middot; dipesan berapa kali</p>
                        <div class="mt-3 max-h-72 space-y-1.5 overflow-y-auto pr-1">
                            @forelse ($laporan['extra']['meja'] as $m)
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="w-28 shrink-0 truncate {{ $loop->first && $m['jumlah'] > 0 ? 'font-extrabold text-[#123F36]' : 'text-gray-600' }}" title="{{ $m['nama'] }}">{{ $m['nama'] }}</span>
                                    <div class="h-4 flex-1 rounded bg-[#F9F7F2]">
                                        <div class="h-4 rounded {{ $loop->first && $m['jumlah'] > 0 ? 'bg-[#123F36]' : 'bg-[#123F36]/50' }}" style="width: {{ $m['jumlah'] > 0 ? max(3, $m['jumlah'] / $laporan['extra']['mejaMax'] * 100) : 0 }}%"></div>
                                    </div>
                                    <span class="w-14 shrink-0 text-right tabular-nums font-bold">{{ $m['jumlah'] }}x</span>
                                </div>
                            @empty
                                <p class="py-6 text-center text-sm text-gray-500">Belum ada data meja.</p>
                            @endforelse
                        </div>
                    </div>
                @endif

                @if ($show['top'])
                <div class="card-surface p-5" data-testid="laporan-top-menus">
                    <h2 class="text-lg font-extrabold text-[#123F36]">Menu Terlaris</h2>
                    <p class="text-[11px] text-gray-500">Periode {{ $laporan['periode'] }}, top 5</p>
                    <ol class="mt-3 space-y-2">
                        @forelse ($topMenus as $i => $m)
                            <li class="text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="truncate font-bold">{{ $i + 1 }}. {{ $m['name'] }}</span>
                                    <span class="tabular-nums text-gray-500">{{ $m['qty'] }} porsi</span>
                                </div>
                                <div class="mt-1 h-2 rounded bg-[#F9F7F2]">
                                    <div class="h-2 rounded bg-[#123F36]/80" style="width: {{ max(3, $m['qty'] / $topMenuMax * 100) }}%"></div>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-center text-sm text-gray-500">Belum ada data menu pada periode ini.</li>
                        @endforelse
                    </ol>
                </div>
                @endif
            </div>
            @endif

            {{-- ===== KEUANGAN: REKAP QRIS + GRAFIK ARUS KAS ===== --}}
            @if ($fin)
            <div class="grid gap-5 lg:grid-cols-3">
                <div class="card-surface p-5 space-y-4" data-testid="laporan-qris">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#123F36]">Rekap QRIS Dinamis</h2>
                        <p class="text-[11px] text-gray-500">Pembayaran DP 50% via QRIS Midtrans</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500">Total diterima via QRIS</p>
                        <p class="mt-1 text-2xl font-extrabold text-[#123F36] break-words">{{ $fin['qris']['total'] }}</p>
                        <p class="mt-0.5 text-xs text-gray-500">{{ number_format($fin['qris']['count'], 0, ',', '.') }} transaksi berhasil
                            @if ($fin['qris']['count'] > 0)&middot; {{ $fin['qris']['verified'] }} terverifikasi Midtrans @endif</p>
                    </div>
                    <div class="border-t border-[#E8DCC4] pt-3">
                        <p class="text-xs font-bold text-gray-500">Pelunasan tunai di kafe</p>
                        <p class="mt-1 text-lg font-extrabold text-gray-800 break-words">{{ $fin['tunai']['total'] }}</p>
                        <p class="mt-0.5 text-xs text-gray-500">{{ number_format($fin['tunai']['count'], 0, ',', '.') }} transaksi</p>
                    </div>
                </div>

                <div class="card-surface p-5 lg:col-span-2" data-testid="laporan-cashflow">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#123F36]">Grafik Arus Kas</h2>
                            <p class="text-[11px] text-gray-500">
                                DP 50% vs Pelunasan, per {{ $fin['grafik'] === 'harian' ? 'hari' : 'bulan' }}
                                &middot; {{ $fin['kedatangan'] ? 'menurut tanggal kedatangan tamu' : 'menurut tanggal pembayaran masuk' }}
                            </p>
                        </div>
                        <div class="flex gap-1">
                            @foreach (['harian' => 'Harian', 'bulanan' => 'Bulanan'] as $gk => $gl)
                                <a href="{{ request()->fullUrlWithQuery(['grafik' => $gk, 'page' => null]) }}"
                                   class="rounded-lg border px-3 py-1 text-xs font-bold transition {{ $fin['grafik'] === $gk ? 'border-[#123F36] bg-[#123F36] text-[#E8DCC4]' : 'border-[#E8DCC4] bg-[#F9F7F2] text-[#123F36] hover:bg-white' }}">{{ $gl }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="relative mt-3 h-64">
                        <canvas id="cashflowChart"></canvas>
                    </div>
                </div>
            </div>
            @endif

            {{-- ===== TABEL DETAIL ===== --}}
            @if ($show['tabel'])
            <section class="card-surface p-5">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="text-lg font-extrabold text-[#123F36]">Rincian Data</h3>
                    <p class="text-xs text-gray-500">{{ number_format($rows->total(), 0, ',', '.') }} baris data</p>
                </div>
                @if (!empty($laporan['catatan']))
                    <p class="mt-1 text-xs text-gray-500">{{ $laporan['catatan'] }}</p>
                @endif

                <div class="mt-3 overflow-x-auto rounded-xl border border-[#E8DCC4]">
                    <table class="w-full border-collapse text-sm">
                        <thead class="bg-[#F9F7F2]">
                            <tr class="border-b border-[#E8DCC4] text-xs text-gray-500">
                                @foreach ($laporan['columns'] as $c)
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold {{ $alignClass($c['align']) }}">{{ $c['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8DCC4] bg-white">
                            @forelse ($rows as $row)
                                <tr class="transition hover:bg-gray-50/50">
                                    @foreach ($laporan['columns'] as $c)
                                        <td class="px-3 py-2.5 {{ $alignClass($c['align']) }}">
                                            @if ($c['type'] === 'status')
                                                <span class="inline-block rounded-full border px-2 py-0.5 text-[11px] font-bold {{ $statusBadge($row[$c['key']]) }}">{{ $row[$c['key']] }}</span>
                                            @elseif ($c['type'] === 'mono')
                                                <span class="font-mono text-xs">{{ $row[$c['key']] }}</span>
                                            @else
                                                {{ $row[$c['key']] }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($laporan['columns']) }}" class="py-8 text-center text-gray-500">
                                        Tidak ada data pada periode dan filter ini. Ubah rentang tanggal atau jenis laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($rows->total() > 0 && $rows->onLastPage() && !empty($laporan['footer']))
                            <tfoot class="border-t-2 border-[#E8DCC4] bg-[#F9F7F2] font-extrabold text-[#123F36]">
                                <tr>
                                    @foreach ($laporan['columns'] as $c)
                                        <td class="px-3 py-3 {{ $alignClass($c['align']) }}">{{ $laporan['footer'][$c['key']] ?? '' }}</td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                @if ($rows->hasPages())
                    <div class="mt-4">{{ $rows->links() }}</div>
                @endif
            </section>
            @else
                @if (!empty($laporan['catatan']))
                    <p class="px-1 text-xs text-gray-500">{{ $laporan['catatan'] }}</p>
                @endif
            @endif

        </div>
    </main>
</div>

@if ($fin)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var d = @json($fin['chart']);
        var el = document.getElementById('cashflowChart');
        if (!el || typeof Chart === 'undefined') return;
        var rp = function (v) {
            if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1).replace('.0', '') + ' jt';
            if (v >= 1000) return 'Rp ' + (v / 1000).toFixed(0) + ' rb';
            return 'Rp ' + v;
        };
        new Chart(el, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [
                    { label: 'DP 50%',    data: d.dp,        backgroundColor: '#123F36', borderRadius: 4 },
                    { label: 'Pelunasan', data: d.pelunasan, backgroundColor: '#C9A24B', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': Rp ' + Number(c.parsed.y).toLocaleString('id-ID'); } } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: rp, font: { size: 10 } } },
                    x: { ticks: { font: { size: 10 }, maxRotation: 60 } }
                }
            }
        });
    });
</script>
@endif

</body>
</html>