<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#123F36">
    <title>Dashboard - Locus Caffe Admin</title>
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
    use App\Models\Setting;

    $mejaRouteName = 'admin.area.index';
    $openHour  = 8;
    $closeHour = 24;

    $waMarketing        = $waMarketing ?? Setting::getValue('wa_marketing', '');
    $waOperasional      = $waOperasional ?? Setting::getValue('wa_operasional', '');

    $trend             = $trend ?? [];
    $todayReservations = $todayReservations ?? collect();
    $daftarMeja        = $daftarMeja ?? [];
    $jadwalMeja        = $jadwalMeja ?? collect();
    $statusMeja        = $statusMeja ?? [];
    $hitungMeja        = $hitungMeja ?? ['kosong' => 0, 'dipesan' => 0, 'terisi' => 0];

    $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');

    $cards = [
        ['Reservasi Hari Ini', $reservasiHariIni ?? 0, 'jadwal kedatangan hari ini', 'kpi-today'],
        ['Menunggu DP', $statusMenunggu ?? 0, 'jadwal hari ini belum dibayar', 'kpi-awaiting-dp'],
        ['Lunas Hari Ini', $statusLunas ?? 0, 'jadwal hari ini siap dilayani', 'kpi-paid'],
        ['Okupansi Hari Ini', ($okupansi ?? 0) . '%', ($hitungMeja['terisi'] + $hitungMeja['dipesan']) . ' dari ' . ($totalMeja ?? 0) . ' meja terpakai', 'kpi-occupancy'],
    ];

    $statusBadge = function ($status) {
        return match ($status) {
            'Lunas'       => 'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]',
            'Menunggu DP' => 'border-[#F0DDA8] bg-[#FBF3D9] text-[#8A6A00]',
            'Batal', 'Dibatalkan', 'Kedaluwarsa', 'Expired' => 'border-[#E9B8B0] bg-[#FBE6E2] text-[#9B2C1F]',
            default       => 'border-[#E8DCC4] bg-[#F9F7F2] text-gray-500',
        };
    };

    $namaMeja = fn ($r) => $r->meja?->kode_meja ?? $r->meja?->nama_meja ?? ($r->meja_id ?: '-');

    $toHour = function ($t) {
        $p = preg_split('/[:.]/', trim((string) $t));
        return ((int) ($p[0] ?? 0)) + ((int) ($p[1] ?? 0)) / 60;
    };

    $span = max(1, $closeHour - $openHour);

    $stateStyle = [
        'kosong'  => ['Kosong',  'border-[#CFE6D8] bg-[#EAF5EE] text-[#123F36]'],
        'dipesan' => ['Dipesan', 'border-[#F0DDA8] bg-[#FBF3D9] text-[#8A6A00]'],
        'terisi'  => ['Terisi',  'border-[#E9B8B0] bg-[#FBE6E2] text-[#9B2C1F]'],
    ];

    $trendMax = max(1, collect($trend)->max('reservations') ?: 1);
@endphp
<body x-data="{
        sidebarOpen: false,
        liveClock: '',
        updateClock() {
            const now = new Date();
            this.liveClock = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
        }
    }"
    x-init="updateClock(); setInterval(() => updateClock(), 1000); setInterval(() => window.location.reload(), 60000);"
    class="text-gray-800">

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
                        <div class="flex items-center gap-2">
                            <h2 class="text-xl font-extrabold text-[#123F36]">Dashboard Operasional</h2>
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#EAF5EE] border border-[#CFE6D8] px-2 py-0.5 text-[10px] font-bold text-[#123F36]">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                LIVE
                            </span>
                        </div>
                        <p class="text-xs font-medium text-gray-500">
                            {{ now()->locale('id')->translatedFormat('l, j F Y') }} &middot;
                            <span x-text="liveClock" class="font-bold text-[#123F36] tabular-nums"></span>
                        </p>
                    </div>
                </div>

                <!-- Info Konfigurasi WA Pengirim & Penerima + Tombol Refresh Realtime -->
                <div class="flex flex-wrap items-center gap-2">
                    <div class="text-xs bg-[#F9F7F2] border border-[#E8DCC4] px-3 py-1.5 rounded-xl flex items-center gap-3">
                        <span>Pengirim: <strong class="text-[#123F36]">{{ $waMarketing ?: 'Belum diset' }}</strong></span>
                        <span class="text-gray-300">|</span>
                        <span>Penerima Ops: <strong class="text-[#123F36]">{{ $waOperasional ?: 'Belum diset' }}</strong></span>
                    </div>
                    <button type="button" id="btn-enable-push"
                            class="rounded-xl bg-[#123F36] px-3 py-1.5 text-xs font-bold text-[#E8DCC4] hover:bg-[#1C5348] transition">
                        Aktifkan Notif
                    </button>
                    <button onclick="window.location.reload()" title="Segarkan data realtime"
                            class="rounded-xl border border-[#E8DCC4] bg-white px-3 py-1.5 text-xs font-bold text-[#123F36] hover:bg-[#F9F7F2] transition">
                        Segarkan
                    </button>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 lg:p-6">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-bold flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
                    </div>
                @endif

                {{-- ===== Kartu ringkasan (KPI Hari Ini) ===== --}}
                <div class="grid gap-4 grid-cols-2 md:grid-cols-4">
                    @foreach ($cards as [$label, $value, $hint, $testid])
                        <div class="card-surface p-5" data-testid="{{ $testid }}">
                            <p class="label-mono text-[9px] text-gray-500">{{ $label }}</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#123F36] tabular-nums" data-testid="{{ $testid }}-value">{{ $value }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 grid gap-4 grid-cols-2 md:grid-cols-4">
                    <div class="card-surface p-5 text-[#E8DCC4]" style="background:#123F36; border-color:#123F36" data-testid="kpi-revenue-today">
                        <p class="label-mono text-[9px] text-[#E8DCC4]/70">Pendapatan Masuk Hari Ini</p>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-white">{{ $rupiah($pendapatanMasukHariIni ?? 0) }}</p>
                        <p class="mt-1 text-xs text-[#E8DCC4]/70">pembayaran diterima hari ini</p>
                    </div>
                    <div class="card-surface p-5" data-testid="kpi-schedule-revenue">
                        <p class="label-mono text-[9px] text-gray-500">Nilai Reservasi Hari Ini</p>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#123F36]">{{ $rupiah($nilaiPesananHariIni ?? 0) }}</p>
                        <p class="mt-1 text-xs text-gray-500">jadwal kedatangan hari ini (lunas)</p>
                    </div>
                    <div class="card-surface p-5" data-testid="kpi-cancelled">
                        <p class="label-mono text-[9px] text-gray-500">Batal / Kedaluwarsa</p>
                        <p class="mt-2 text-3xl font-extrabold tabular-nums text-[#9B2C1F]" data-testid="kpi-cancelled-value">{{ $batalHariIni ?? 0 }}</p>
                        <p class="mt-1 text-xs text-gray-500">jadwal hari ini dibatalkan</p>
                    </div>
                    <div class="card-surface p-5" data-testid="kpi-available-tables">
                        <p class="label-mono text-[9px] text-gray-500">Meja Kosong Sekarang</p>
                        <p class="mt-2 text-3xl font-extrabold tabular-nums text-[#123F36]" data-testid="kpi-available-tables-value">{{ $hitungMeja['kosong'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-gray-500">siap untuk walk-in saat ini</p>
                    </div>
                </div>

                {{-- ===== Tren 7 hari + Status meja real-time ===== --}}
                <div class="mt-6 grid gap-5 lg:grid-cols-12">
                    <div class="card-surface p-5 lg:col-span-8" data-testid="dashboard-trend">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-extrabold text-[#123F36]">Tren Reservasi &amp; Pendapatan (7 Hari Terakhir)</h2>
                            <span class="text-[10px] text-gray-500">batang = jumlah reservasi</span>
                        </div>
                        @if (count($trend))
                            <div class="mt-5 flex h-44 items-end gap-2">
                                @foreach ($trend as $d)
                                    @php $h = max(4, ($d['reservations'] ?? 0) / $trendMax * 100); @endphp
                                    <div class="flex h-full flex-1 flex-col items-center justify-end">
                                        <span class="mb-1 text-[11px] font-bold tabular-nums text-[#123F36]">{{ $d['reservations'] ?? 0 }}</span>
                                        <div class="w-full rounded-t-md {{ !empty($d['is_today']) ? 'bg-[#123F36]' : 'bg-[#123F36]/55' }}" style="height: {{ $h }}%"></div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2 flex gap-2">
                                @foreach ($trend as $d)
                                    <div class="flex-1 text-center">
                                        <p class="text-xs font-bold {{ !empty($d['is_today']) ? 'text-[#123F36] underline' : '' }}">
                                            {{ !empty($d['is_today']) ? 'Hari Ini' : ($d['label'] ?? '') }}
                                        </p>
                                        <p class="text-[10px] tabular-nums text-gray-500">{{ $rupiah($d['revenue'] ?? 0) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="py-10 text-center text-sm text-gray-500">Belum ada data tren.</p>
                        @endif
                    </div>

                    <div class="card-surface p-5 lg:col-span-4" data-testid="dashboard-table-status">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-extrabold text-[#123F36]">Status Meja Saat Ini</h2>
                            @if (Route::has($mejaRouteName))
                                <a href="{{ route($mejaRouteName) }}" class="text-xs font-bold text-[#123F36] underline" data-testid="dashboard-tables-link">Kelola</a>
                            @endif
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                            @foreach ($stateStyle as $key => [$lbl, $cls])
                                <span class="rounded-full border px-2 py-0.5 font-semibold {{ $cls }}">{{ $lbl }} &middot; {{ $hitungMeja[$key] ?? 0 }}</span>
                            @endforeach
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2 max-h-72 overflow-y-auto">
                            @forelse ($daftarMeja as $m)
                                @php [$lbl, $cls] = $stateStyle[$statusMeja[$m['key']] ?? 'kosong']; @endphp
                                <div class="rounded-lg border p-2 text-center {{ $cls }}" title="{{ $m['nama'] ?? $m['label'] }} - {{ $lbl }}" data-testid="table-status-{{ $m['key'] }}">
                                    <p class="text-sm font-bold">{{ $m['label'] }}</p>
                                    <p class="text-[10px]">{{ $m['kapasitas'] ? $m['kapasitas'] . 'p · ' : '' }}{{ $lbl }}</p>
                                </div>
                            @empty
                                <p class="col-span-3 py-6 text-center text-sm text-gray-500">Belum ada meja.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ===== Timeline meja + Kedatangan hari ini ===== --}}
                <div class="mt-5 grid gap-5 lg:grid-cols-12">
                    <div class="card-surface p-5 lg:col-span-8 overflow-x-auto" data-testid="dashboard-table-timeline">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-extrabold text-[#123F36]">Timeline Meja Hari Ini</h2>
                            <span class="text-[11px] text-gray-500">08:00 – 24:00 WIB</span>
                        </div>
                        <div class="mt-4 min-w-[640px]">
                            <div class="ml-24 flex text-[10px] text-gray-500">
                                @for ($h = $openHour; $h < $closeHour; $h++)<span class="flex-1">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}</span>@endfor
                            </div>
                            @forelse ($daftarMeja as $m)
                                <div class="mt-1.5 flex items-center">
                                    <span class="w-24 shrink-0 truncate text-xs font-bold">{{ $m['label'] }} @if($m['kapasitas'])<span class="font-normal text-gray-500">{{ $m['kapasitas'] }}p</span>@endif</span>
                                    <div class="relative h-7 flex-1 rounded-md bg-[#F9F7F2] border border-[#E8DCC4]">
                                        @foreach ($jadwalMeja->get($m['key'], collect()) as $r)
                                            @php
                                                $s = $toHour($r->jam_kedatangan);
                                                $e = $toHour($r->jam_selesai);
                                                $left = max(0, ($s - $openHour) / $span * 100);
                                                $width = max(2, ($e - $s) / $span * 100);
                                            @endphp
                                            <div title="{{ $r->invoice_id }} · {{ $r->nama_pemesan }} · {{ substr((string)$r->jam_kedatangan, 0, 5) }}-{{ substr((string)$r->jam_selesai, 0, 5) }}"
                                                 style="left: {{ $left }}%; width: {{ $width }}%;"
                                                 class="absolute top-0.5 bottom-0.5 truncate rounded px-1.5 text-[10px] leading-5 border {{ $statusBadge($r->status) }}"
                                                 data-testid="timeline-block-{{ $r->invoice_id }}">{{ $r->nama_pemesan }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p class="py-6 text-center text-sm text-gray-500">Belum ada meja.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="card-surface p-5 lg:col-span-4" data-testid="dashboard-today-list">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-extrabold text-[#123F36]">Kedatangan Hari Ini</h2>
                            <span class="text-xs font-bold text-gray-500">{{ $todayReservations->count() }} jadwal</span>
                        </div>
                        <ul class="mt-3 divide-y divide-[#E8DCC4] max-h-80 overflow-y-auto">
                            @forelse ($todayReservations as $r)
                                <li class="flex items-start justify-between gap-2 py-3" data-testid="dashboard-today-item-{{ $r->invoice_id }}">
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-bold text-[#123F36]">{{ $r->nama_pemesan }}</span>
                                        <span class="block text-xs text-gray-500">{{ substr((string)$r->jam_kedatangan, 0, 5) }} - {{ substr((string)$r->jam_selesai, 0, 5) }} &middot; {{ $namaMeja($r) }}</span>
                                    </span>
                                    <span class="shrink-0 rounded-full border px-2 py-0.5 text-[11px] font-bold {{ $statusBadge($r->status) }}">{{ $r->status }}</span>
                                </li>
                            @empty
                                <li class="py-6 text-center text-sm text-gray-500">Belum ada reservasi hari ini.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        document.getElementById('btn-enable-push')?.addEventListener('click', async () => {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                alert('Browser ini tidak mendukung Push Notification (gunakan localhost atau HTTPS).');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                alert('Izin notifikasi ditolak.');
                return;
            }

            const registration = await navigator.serviceWorker.register('/sw.js');
            await navigator.serviceWorker.ready;

            const vapidPublicKey = "{{ config('webpush.vapid.public_key') }}";
            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
            });

            const res = await fetch("{{ route('push.subscribe') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(subscription)
            });

            if (res.ok) {
                alert('Notifikasi reservasi aktif di perangkat ini!');
            } else {
                alert('Gagal menyimpan subscription ke server.');
            }
        });
    </script>
</body>
</html>