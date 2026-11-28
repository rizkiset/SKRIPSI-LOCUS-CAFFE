<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\ReservationMenu;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    private const JENIS = [
        'reservasi' => 'Laporan Reservasi',
        'menu'      => 'Laporan Menu',
        'keuangan'  => 'Laporan Keuangan',
    ];

    private const PRESET = [
        'hari_ini'  => 'Hari Ini',
        '7_hari'    => '7 Hari Terakhir',
        'bulan_ini' => 'Bulan Ini',
        'bulan_lalu' => 'Bulan Lalu',
        '3_bulan'   => '3 Bulan Terakhir',
        'tahun_ini' => 'Tahun Ini',
    ];

    private const STATUS = [
        ''        => 'Semua Status',
        'lunas'   => 'Lunas',
        'pending' => 'Pending / Menunggu DP',
        'batal'   => 'Batal / Kedaluwarsa',
    ];

    private const WAKTU = [
        'pembayaran' => 'Tanggal Pembayaran Masuk',
        'kedatangan' => 'Tanggal Kedatangan Tamu',
    ];

    private array $statusBatal = ['Batal', 'Dibatalkan', 'Kedaluwarsa', 'Expired'];

    /* =====================================================================
     |  HALAMAN LAPORAN
     * ===================================================================== */
    public function index(Request $request)
    {
        $filter  = $this->resolveFilter($request);
        $laporan = $this->buildReport($filter);

        $perPage = 20;
        $page    = LengthAwarePaginator::resolveCurrentPage();
        $rows    = new LengthAwarePaginator(
            $laporan['rows']->forPage($page, $perPage)->values(),
            $laporan['rows']->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.laporan.index', [
            'filter'     => $filter,
            'laporan'    => $laporan,
            'rows'       => $rows,
            'jenisList'  => self::JENIS,
            'presetList' => self::PRESET,
            'statusList' => self::STATUS,
            'peakHours'  => $laporan['peakHours'],
            'peakMax'    => $laporan['peakMax'],
            'topMenus'   => $laporan['topMenus'],
            'topMenuMax' => $laporan['topMenuMax'],
        ]);
    }

    /* =====================================================================
     |  CETAK PDF (mengikuti filter yang aktif)
     * ===================================================================== */
    public function cetakPdf(Request $request)
    {
        $filter  = $this->resolveFilter($request);
        $laporan = $this->buildReport($filter);

        $kafe = [
            'nama'    => Setting::getValue('nama_kafe', 'Locus Caffe'),
            'alamat'  => Setting::getValue('alamat_kafe', ''),
            'telepon' => Setting::getValue('telepon_kafe', ''),
        ];

        $dicetakOleh = auth()->user()->name ?? '-';
        $dicetakPada = now()->locale('id')->translatedFormat('j F Y, H:i') . ' WIB';

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Mencetak ' . $laporan['judul'] . ' periode ' . $laporan['periode'],
        ]);

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'laporan'     => $laporan,
            'kafe'        => $kafe,
            'dicetakOleh' => $dicetakOleh,
            'dicetakPada' => $dicetakPada,
            'peakHours'   => $laporan['peakHours'],
            'peakMax'     => $laporan['peakMax'],
            'topMenus'    => $laporan['topMenus'],
            'topMenuMax'  => $laporan['topMenuMax'],
        ])->setPaper('a4', 'landscape');

        $nama = 'Laporan-' . Str::studly($filter['jenis'])
            . '_' . $filter['dari']->toDateString()
            . '_sd_' . $filter['sampai']->toDateString() . '.pdf';

        return $pdf->download($nama);
    }

    /* =====================================================================
     |  FILTER
     * ===================================================================== */
    private function resolveFilter(Request $request): array
    {
        $today  = now()->startOfDay();
        $preset = (string) $request->input('preset', 'bulan_ini');

        switch ($preset) {
            case 'hari_ini':
                $dari   = $today->copy();
                $sampai = $today->copy();
                break;
            case '7_hari':
                $dari   = $today->copy()->subDays(6);
                $sampai = $today->copy();
                break;
            case 'bulan_lalu':
                $dari   = $today->copy()->subMonthNoOverflow()->startOfMonth();
                $sampai = $today->copy()->subMonthNoOverflow()->endOfMonth()->startOfDay();
                break;
            case '3_bulan':
                // 3 bulan kalender terakhir: awal bulan 2 bulan lalu s/d akhir bulan ini
                $dari   = $today->copy()->subMonthsNoOverflow(2)->startOfMonth();
                $sampai = $today->copy()->endOfMonth()->startOfDay();
                break;
            case 'tahun_ini':
                $dari   = $today->copy()->startOfYear();
                $sampai = $today->copy()->endOfYear()->startOfDay();
                break;
            case 'custom':
                $dari   = $this->parseDate($request->input('dari'), $today->copy()->startOfMonth());
                $sampai = $this->parseDate($request->input('sampai'), $today->copy());
                break;
            default:
                $preset = 'bulan_ini';
                $dari   = $today->copy()->startOfMonth();
                $sampai = $today->copy()->endOfMonth()->startOfDay();
        }

        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $jenis = (string) $request->input('jenis', 'reservasi');
        if (!array_key_exists($jenis, self::JENIS)) {
            $jenis = 'reservasi';
        }

        $status = (string) $request->input('status', '');
        if ($jenis === 'keuangan' || !array_key_exists($status, self::STATUS)) {
            $status = '';
        }

        // Acuan waktu (khusus laporan keuangan)
        $waktu = (string) $request->input('waktu', 'pembayaran');
        if (!array_key_exists($waktu, self::WAKTU)) {
            $waktu = 'pembayaran';
        }

        // Granularitas grafik arus kas: harian / bulanan (otomatis mengikuti panjang periode)
        $hari   = abs((int) $dari->diffInDays($sampai)) + 1;
        $grafik = (string) $request->input('grafik', '');
        if (!in_array($grafik, ['harian', 'bulanan'], true)) {
            $grafik = $hari > 31 ? 'bulanan' : 'harian';
        }
        if ($grafik === 'harian' && $hari > 92) {
            $grafik = 'bulanan';
        }

        return compact('preset', 'dari', 'sampai', 'jenis', 'status', 'waktu', 'grafik');
    }

    private function parseDate($value, Carbon $default): Carbon
    {
        try {
            return $value ? Carbon::parse($value)->startOfDay() : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /* =====================================================================
     |  PENGAMBILAN DATA
     * ===================================================================== */
    private function fetch(array $f): Collection
    {
        $query = Reservation::with('meja.area');

        if ($f['jenis'] === 'keuangan') {
            $from = $f['dari']->copy()->startOfDay();
            $to   = $f['sampai']->copy()->endOfDay();

            if ($f['waktu'] === 'kedatangan') {
                // Rekonsiliasi jadwal: berdasarkan tanggal kedatangan tamu
                return $query->whereBetween('tanggal', [$f['dari']->toDateString(), $f['sampai']->toDateString()])
                    ->orderByDesc('tanggal')
                    ->orderByDesc('jam_kedatangan')
                    ->get();
            }

            // Tutup buku: berdasarkan tanggal uang masuk (DP / pelunasan).
            // Transaksi yang belum bayar DP ikut diambil berdasarkan tanggal dibuat (untuk nilai pending).
            return $query->where(function ($q) use ($from, $to) {
                    $q->whereBetween('paid_at', [$from, $to])
                      ->orWhereBetween('pelunasan_at', [$from, $to])
                      ->orWhere(fn ($x) => $x->whereNull('paid_at')->whereBetween('created_at', [$from, $to]));
                })
                ->orderByDesc('paid_at')
                ->orderByDesc('created_at')
                ->get();
        }

        $data = $query
            ->whereBetween('tanggal', [$f['dari']->toDateString(), $f['sampai']->toDateString()])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_kedatangan')
            ->get();

        return match ($f['status']) {
            'lunas'   => $data->filter(fn ($r) => $this->isLunas($r))->values(),
            'pending' => $data->filter(fn ($r) => $this->isPending($r))->values(),
            'batal'   => $data->filter(fn ($r) => $this->isBatal($r))->values(),
            default   => $f['jenis'] === 'menu' ? $data->reject(fn ($r) => $this->isBatal($r))->values() : $data,
        };
    }

    private function isBatal($r): bool   { return in_array($r->status, $this->statusBatal, true); }
    private function isLunas($r): bool   { return $r->status === 'Lunas'; }
    private function isPending($r): bool { return !$this->isLunas($r) && !$this->isBatal($r); }

    /* =====================================================================
     |  BANGUN LAPORAN & INSIGHT GRAFIK
     * ===================================================================== */
    private function buildReport(array $f): array
    {
        $data = $this->fetch($f);

        $laporan = match ($f['jenis']) {
            'menu'     => $this->laporanMenu($data),
            'keuangan' => $this->laporanKeuangan($data, $f),
            default    => $this->laporanReservasi($data, $f),
        };

        // Insight Jam Tersibuk & Menu Terlaris mengikuti data terfilter
        $insights = $this->buildInsights($data, $f);

        $basis = $f['jenis'] === 'keuangan'
            ? ($f['waktu'] === 'kedatangan' ? 'Berdasarkan tanggal kedatangan tamu' : 'Berdasarkan tanggal pembayaran masuk')
            : 'Berdasarkan tanggal reservasi';

        $statusLabel = $f['jenis'] === 'keuangan'
            ? 'Semua transaksi (DP, pelunasan, pending, hangus)'
            : self::STATUS[$f['status']];

        // Bagian laporan yang ditampilkan per jenis
        $show = match ($f['jenis']) {
            'menu'     => ['peak' => false, 'top' => true,  'tabel' => true,  'hari' => false, 'meja' => false],
            'keuangan' => ['peak' => false, 'top' => false, 'tabel' => true,  'hari' => false, 'meja' => false],
            default    => ['peak' => true,  'top' => false, 'tabel' => false, 'hari' => true,  'meja' => true],
        };

        return $laporan + $insights + [
            'jenis'        => $f['jenis'],
            'judul'        => self::JENIS[$f['jenis']],
            'basis'        => $basis,
            'status_label' => $statusLabel,
            'show'         => $show,
            'periode'      => $this->periodeLabel($f['dari'], $f['sampai']),
        ];
    }

    private function buildInsights(Collection $data, array $f): array
    {
        // Kecualikan reservasi batal dari statistik jam tersibuk & menu terlaris kecuali user memang memilih filter 'batal'
        $validReservations = $f['status'] === 'batal'
            ? $data
            : $data->reject(fn ($r) => $this->isBatal($r))->values();

        // 1. Jam Reservasi Tersibuk (berdasarkan jam_kedatangan)
        $peakHours = $validReservations
            ->filter(fn ($r) => !empty($r->jam_kedatangan))
            ->groupBy(fn ($r) => (int) substr((string) $r->jam_kedatangan, 0, 2))
            ->map(fn ($group) => $group->count())
            ->sortKeys()
            ->all();

        $peakMax = !empty($peakHours) ? max(1, max($peakHours)) : 1;

        // 2. Menu Terlaris (Top 5)
        $items = $this->collectItems($validReservations);
        $topMenus = $items
            ->groupBy('nama')
            ->map(fn ($g, $nama) => [
                'name' => $nama,
                'qty'  => (int) $g->sum('qty'),
            ])
            ->sortByDesc('qty')
            ->take(5)
            ->values()
            ->all();

        $topMenuMax = !empty($topMenus) ? max(1, max(array_column($topMenus, 'qty'))) : 1;

        return compact('peakHours', 'peakMax', 'topMenus', 'topMenuMax');
    }

    /* ---------- Reservasi ---------- */
    private function laporanReservasi(Collection $data, array $f): array
    {
        $lunas   = $data->filter(fn ($r) => $this->isLunas($r));
        $pending = $data->filter(fn ($r) => $this->isPending($r));
        $batal   = $data->filter(fn ($r) => $this->isBatal($r));

        $total      = $data->count();
        $nilaiLunas = (float) $lunas->sum('total_price');
        $dpDiterima = (float) $lunas->sum('dp_amount');

        // Reservasi batal tidak dihitung untuk meja favorit & hari ramai (kecuali filter 'batal')
        $valid = $f['status'] === 'batal' ? $data : $data->reject(fn ($r) => $this->isBatal($r))->values();

        // Meja favorit: seluruh meja + berapa kali dipesan
        $hitungMeja = $valid->groupBy(fn ($r) => (string) $r->meja_id)->map->count();
        $mejaList   = Meja::with('area')->get()
            ->map(fn ($m) => [
                'nama'   => $this->labelMeja($m),
                'jumlah' => (int) ($hitungMeja[(string) $m->getKey()] ?? 0),
            ])
            ->sortBy([['jumlah', 'desc'], ['nama', 'asc']])
            ->values()
            ->all();
        $mejaFav = !empty($mejaList) && $mejaList[0]['jumlah'] > 0 ? $mejaList[0] : null;
        $mejaMax = !empty($mejaList) ? max(1, max(array_column($mejaList, 'jumlah'))) : 1;

        // Hari paling ramai: satu minggu penuh (Senin - Minggu)
        $urutHari = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 0];
        $perHari  = $valid->filter(fn ($r) => !empty($r->tanggal))
            ->groupBy(fn ($r) => Carbon::parse($r->tanggal)->dayOfWeek)
            ->map->count();
        $hariChart = collect($urutHari)
            ->map(fn ($dow, $nama) => ['nama' => $nama, 'jumlah' => (int) ($perHari[$dow] ?? 0)])
            ->values()
            ->all();
        $hariMax   = max(1, max(array_column($hariChart, 'jumlah')));
        $hariRamai = collect($hariChart)->sortByDesc('jumlah')->first();
        $hariRamai = ($hariRamai && $hariRamai['jumlah'] > 0) ? $hariRamai : null;

        $kpi = [
            ['label' => 'Total Transaksi',     'value' => number_format($total, 0, ',', '.'), 'sub' => 'Semua reservasi pada periode', 'tone' => 'default'],
            ['label' => 'Nilai Pesanan Lunas', 'value' => $this->rupiah($nilaiLunas),         'sub' => $lunas->count() . ' reservasi lunas', 'tone' => 'green'],
            ['label' => 'DP Diterima',         'value' => $this->rupiah($dpDiterima),         'sub' => 'Dari reservasi lunas', 'tone' => 'green'],
            ['label' => 'Nilai Pending',       'value' => $this->rupiah($pending->sum('total_price')), 'sub' => $pending->count() . ' menunggu pembayaran', 'tone' => 'yellow'],
            ['label' => 'Rata-rata Transaksi', 'value' => $this->rupiah($lunas->count() ? $nilaiLunas / $lunas->count() : 0), 'sub' => 'Per reservasi lunas', 'tone' => 'default'],
            ['label' => 'Tingkat Pembatalan',  'value' => ($total ? round($batal->count() / $total * 100, 1) : 0) . '%', 'sub' => $batal->count() . ' batal / kedaluwarsa', 'tone' => 'red'],
            ['label' => 'Meja Favorit',        'value' => $mejaFav['nama'] ?? '-',  'sub' => $mejaFav ? 'Dipesan ' . $mejaFav['jumlah'] . ' kali' : 'Belum ada data', 'tone' => 'default'],
            ['label' => 'Hari Paling Ramai',   'value' => $hariRamai['nama'] ?? '-', 'sub' => $hariRamai ? $hariRamai['jumlah'] . ' reservasi' : 'Belum ada data', 'tone' => 'default'],
        ];

        $columns = [
            ['key' => 'no',      'label' => 'No',          'align' => 'center', 'type' => 'text'],
            ['key' => 'invoice', 'label' => 'Invoice',     'align' => 'left',   'type' => 'mono'],
            ['key' => 'pemesan', 'label' => 'Pemesan',     'align' => 'left',   'type' => 'text'],
            ['key' => 'tanggal', 'label' => 'Tanggal',     'align' => 'left',   'type' => 'text'],
            ['key' => 'jam',     'label' => 'Jam',         'align' => 'left',   'type' => 'text'],
            ['key' => 'meja',    'label' => 'Meja / Area', 'align' => 'left',   'type' => 'text'],
            ['key' => 'total',   'label' => 'Total',       'align' => 'right',  'type' => 'text'],
            ['key' => 'dp',      'label' => 'Nominal DP',  'align' => 'right',  'type' => 'text'],
            ['key' => 'status',  'label' => 'Status',      'align' => 'center', 'type' => 'status'],
        ];

        $rows = $data->values()->map(fn ($r, $i) => [
            'no'      => $i + 1,
            'invoice' => $r->invoice_id,
            'pemesan' => $r->nama_pemesan,
            'tanggal' => $this->tgl($r->tanggal),
            'jam'     => substr((string) $r->jam_kedatangan, 0, 5) . ' - ' . substr((string) $r->jam_selesai, 0, 5),
            'meja'    => $this->namaMeja($r),
            'total'   => $this->rupiah($r->total_price),
            'dp'      => $this->rupiah($r->dp_amount),
            'status'  => $r->status,
        ]);

        $footer = [
            'invoice' => 'TOTAL LUNAS',
            'total'   => $this->rupiah($nilaiLunas),
            'dp'      => $this->rupiah($dpDiterima),
        ];

        return [
            'catatan' => 'Nilai pesanan dan DP diterima dihitung dari reservasi berstatus Lunas.',
            'kpi'     => $kpi,
            'columns' => $columns,
            'rows'    => $rows,
            'footer'  => $footer,
            'extra'   => [
                'meja'     => $mejaList,
                'mejaMax'  => $mejaMax,
                'hari'     => $hariChart,
                'hariMax'  => $hariMax,
                'hariTop'  => $hariRamai['nama'] ?? null,
            ],
        ];
    }

    /* ---------- Menu ---------- */
    private function laporanMenu(Collection $data): array
    {
        $items = $this->collectItems($data);

        $grup = $items->groupBy('nama')->map(fn ($g, $nama) => [
            'nama'      => $nama,
            'kategori'  => $g->first()['kategori'],
            'harga'     => $g->first()['harga'],
            'qty'       => $g->sum('qty'),
            'reservasi' => $g->pluck('reservasi_id')->unique()->count(),
            'omzet'     => $g->sum('subtotal'),
        ])->sortByDesc('qty')->values();

        // Tampilkan SELURUH menu yang diinput admin, termasuk yang belum terjual (qty 0)
        $terjualNama = $grup->pluck('nama')->all();
        $belumTerjual = $this->loadMenus()
            ->map(fn ($m) => [
                'nama'      => $m->name ?? $m->nama ?? '-',
                'kategori'  => $this->kategoriMenu($m),
                'harga'     => (float) ($m->price ?? $m->harga ?? 0),
                'qty'       => 0,
                'reservasi' => 0,
                'omzet'     => 0,
            ])
            ->reject(fn ($g) => in_array($g['nama'], $terjualNama, true))
            ->unique('nama')
            ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $semuaMenu = $grup->concat($belumTerjual)->values();

        $totalQty   = (int) $grup->sum('qty');
        $totalOmzet = (float) $grup->sum('omzet');
        $jmlReserv  = $items->pluck('reservasi_id')->unique()->count();
        $terlaris   = $grup->first();

        $kpi = [
            ['label' => 'Total Item Terjual',    'value' => number_format($totalQty, 0, ',', '.'), 'sub' => 'Jumlah porsi pada periode', 'tone' => 'default'],
            ['label' => 'Jenis Menu Terjual',    'value' => number_format($grup->count(), 0, ',', '.'), 'sub' => 'Dari ' . $semuaMenu->count() . ' menu terdaftar', 'tone' => 'default'],
            ['label' => 'Omzet Menu',            'value' => $this->rupiah($totalOmzet), 'sub' => 'Total subtotal semua menu', 'tone' => 'green'],
            ['label' => 'Menu Terlaris',         'value' => $terlaris['nama'] ?? '-', 'sub' => $terlaris ? $terlaris['qty'] . ' porsi terjual' : 'Belum ada data', 'tone' => 'default'],
            ['label' => 'Reservasi Berisi Menu', 'value' => number_format($jmlReserv, 0, ',', '.'), 'sub' => 'Reservasi yang memesan menu', 'tone' => 'default'],
            ['label' => 'Rata-rata Porsi',       'value' => number_format($jmlReserv ? $totalQty / $jmlReserv : 0, 1, ',', '.'), 'sub' => 'Per reservasi', 'tone' => 'default'],
        ];

        $columns = [
            ['key' => 'no',        'label' => 'No',            'align' => 'center', 'type' => 'text'],
            ['key' => 'menu',      'label' => 'Nama Menu',     'align' => 'left',   'type' => 'text'],
            ['key' => 'kategori',  'label' => 'Kategori',      'align' => 'left',   'type' => 'text'],
            ['key' => 'harga',     'label' => 'Harga Satuan',  'align' => 'right',  'type' => 'text'],
            ['key' => 'qty',       'label' => 'Qty Terjual',   'align' => 'right',  'type' => 'text'],
            ['key' => 'omzet',     'label' => 'Omzet',         'align' => 'right',  'type' => 'text'],
        ];

        $rows = $semuaMenu->map(fn ($g, $i) => [
            'no'        => $i + 1,
            'menu'      => $g['nama'],
            'kategori'  => $g['kategori'],
            'harga'     => $this->rupiah($g['harga']),
            'qty'       => number_format($g['qty'], 0, ',', '.'),
            'omzet'     => $this->rupiah($g['omzet']),
        ]);

        $footer = [
            'menu'  => 'TOTAL',
            'qty'   => number_format($totalQty, 0, ',', '.'),
            'omzet' => $this->rupiah($totalOmzet),
        ];

        return [
            'catatan' => $this->catatanMenu(),
            'kpi'     => $kpi,
            'columns' => $columns,
            'rows'    => $rows,
            'footer'  => $footer,
        ];
    }

    private function catatanMenu(): string
    {
        return 'Menampilkan seluruh menu terdaftar, diurutkan dari yang terlaris; menu yang belum terjual tampil dengan qty 0. Tanpa filter status, pesanan batal/kedaluwarsa tidak dihitung.';
    }

    /* ---------- Keuangan ---------- */
    private function laporanKeuangan(Collection $data, array $f): array
    {
        $kedatangan = $f['waktu'] === 'kedatangan';
        $from       = $f['dari']->copy()->startOfDay();
        $to         = $f['sampai']->copy()->endOfDay();
        $inRange    = fn (?Carbon $c) => $c && ($kedatangan || $c->between($from, $to));

        // Analisis tiap reservasi: DP, pelunasan (tunai di kafe), hangus
        $e = $data->values()->map(function ($r) use ($inRange) {
            $total  = (float) $r->total_price;

            // DP dianggap sudah dibayar bila paid_at terisi ATAU status reservasi 'Lunas'.
            // Bila paid_at kosong, tanggal bayar memakai tanggal reservasi dibuat.
            $paidAt = $this->toCarbon($r->paid_at) ?? ($this->isLunas($r) ? $this->toCarbon($r->created_at) : null);
            $dp     = (float) $r->dp_amount;
            if ($paidAt && $dp <= 0) {
                $dp = round($total * 0.5, 2); // DP 50% bila nominal DP belum tersimpan
            }
            $pelAt  = $this->toCarbon($r->pelunasan_at ?? null);
            $pel    = $pelAt ? ((float) ($r->pelunasan_amount ?? 0) > 0 ? (float) $r->pelunasan_amount : max(0, $total - $dp)) : 0.0;

            return [
                'r'      => $r,
                'total'  => $total,
                'dp'     => $dp,
                'pel'    => $pel,
                'paidAt' => $paidAt,
                'pelAt'  => $pelAt,
                'dpIn'   => $inRange($paidAt) ? $dp : 0.0,
                'pelIn'  => $inRange($pelAt) ? $pel : 0.0,
                'hangus' => $this->isHangus($r, $paidAt, $pelAt),
            ];
        });

        // ---- Summary cards ----
        $danaDp     = (float) $e->sum('dpIn');
        $danaPel    = (float) $e->sum('pelIn');
        $danaMasuk  = $danaDp + $danaPel;

        $sisaRows   = $e->filter(fn ($x) => $x['paidAt'] && !$x['pelAt'] && !$x['hangus']);
        $sisa       = (float) $sisaRows->sum(fn ($x) => max(0, $x['total'] - $x['dp']));

        $pendingRows = $e->filter(fn ($x) => !$x['paidAt'] && !$this->isBatal($x['r']));
        $pending     = (float) $pendingRows->sum('total');

        $hangusRows  = $e->filter(fn ($x) => $x['hangus']);
        $hangus      = (float) $hangusRows->sum('dp');
        $batalNoDp   = $e->filter(fn ($x) => !$x['paidAt'] && $this->isBatal($x['r']));

        $kpi = [
            ['label' => 'Total Dana Masuk',   'value' => $this->rupiah($danaMasuk), 'sub' => 'DP 50% ' . $this->rupiah($danaDp) . ' + Pelunasan ' . $this->rupiah($danaPel), 'tone' => 'green'],
            ['label' => 'Sisa Tagihan 50%',   'value' => $this->rupiah($sisa),      'sub' => $sisaRows->count() . ' reservasi belum dilunasi', 'tone' => 'yellow'],
            ['label' => 'Transaksi Pending',  'value' => $this->rupiah($pending),   'sub' => $pendingRows->count() . ' reservasi belum bayar DP', 'tone' => 'default'],
            ['label' => 'Batal / DP Hangus',  'value' => $this->rupiah($hangus),    'sub' => $hangusRows->count() . ' DP hangus · ' . $batalNoDp->count() . ' batal sebelum bayar DP (senilai ' . $this->rupiah($batalNoDp->sum('total')) . ')', 'tone' => 'red'],
        ];

        // ---- Rekap QRIS dinamis (pembayaran DP via Midtrans) ----
        $qrisRows = $e->filter(fn ($x) => $x['dpIn'] > 0); // DP hanya dibayar via QRIS dinamis Midtrans
        $tunaiRows = $e->filter(fn ($x) => $x['pelIn'] > 0);

        // ---- Grafik arus kas ----
        $g      = $f['grafik'];
        $bucket = [];
        $cursor = $g === 'harian' ? $f['dari']->copy() : $f['dari']->copy()->startOfMonth();
        while ($cursor->lte($f['sampai'])) {
            $key          = $g === 'harian' ? $cursor->format('Y-m-d') : $cursor->format('Y-m');
            $bucket[$key] = [
                'label'     => $g === 'harian'
                    ? $cursor->copy()->locale('id')->translatedFormat('j M')
                    : $cursor->copy()->locale('id')->translatedFormat('M Y'),
                'dp'        => 0.0,
                'pelunasan' => 0.0,
            ];
            $g === 'harian' ? $cursor->addDay() : $cursor->addMonthNoOverflow();
        }

        $keyOf = fn (Carbon $c) => $g === 'harian' ? $c->format('Y-m-d') : $c->format('Y-m');
        foreach ($e as $x) {
            // Acuan pembayaran: tanggal uang masuk; acuan kedatangan: tanggal kedatangan tamu
            $kDp  = $kedatangan ? $this->toCarbon($x['r']->tanggal) : $x['paidAt'];
            $kPel = $kedatangan ? $this->toCarbon($x['r']->tanggal) : $x['pelAt'];

            if ($x['dpIn'] > 0 && $kDp && isset($bucket[$keyOf($kDp)])) {
                $bucket[$keyOf($kDp)]['dp'] += $x['dpIn'];
            }
            if ($x['pelIn'] > 0 && $kPel && isset($bucket[$keyOf($kPel)])) {
                $bucket[$keyOf($kPel)]['pelunasan'] += $x['pelIn'];
            }
        }
        $periods   = array_values($bucket);
        $chartMax  = max(1, ...array_map(fn ($p) => max($p['dp'], $p['pelunasan']), $periods ?: [['dp' => 0, 'pelunasan' => 0]]));

        // ---- Tabel rincian ----
        $columns = [
            ['key' => 'no',        'label' => 'No',              'align' => 'center', 'type' => 'text'],
            ['key' => 'tgl_bayar', 'label' => 'Tgl Bayar DP',    'align' => 'left',   'type' => 'text'],
            ['key' => 'invoice',   'label' => 'Invoice',         'align' => 'left',   'type' => 'mono'],
            ['key' => 'pemesan',   'label' => 'Pemesan',         'align' => 'left',   'type' => 'text'],
            ['key' => 'tgl_datang','label' => 'Tgl Kedatangan',  'align' => 'left',   'type' => 'text'],
            ['key' => 'total',     'label' => 'Nilai Pesanan',   'align' => 'right',  'type' => 'text'],
            ['key' => 'dp',        'label' => 'DP 50%',          'align' => 'right',  'type' => 'text'],
            ['key' => 'pelunasan', 'label' => 'Pelunasan',       'align' => 'right',  'type' => 'text'],
            ['key' => 'sisa',      'label' => 'Sisa Tagihan',    'align' => 'right',  'type' => 'text'],
            ['key' => 'status',    'label' => 'Status',          'align' => 'center', 'type' => 'status'],
        ];

        $rows = $e->map(function ($x, $i) {
            $r = $x['r'];
            if ($this->isBatal($r) && !$x['paidAt']) {
                $status = 'Batal';
            } elseif ($x['hangus']) {
                $status = 'DP Hangus';
            } elseif ($x['pelAt']) {
                $status = 'Lunas Penuh';
            } elseif ($x['paidAt']) {
                $status = 'DP Dibayar';
            } else {
                $status = 'Menunggu DP';
            }

            $sisaRow = ($x['paidAt'] && !$x['pelAt'] && !$x['hangus']) ? max(0, $x['total'] - $x['dp']) : 0;

            return [
                'no'         => $i + 1,
                'tgl_bayar'  => $x['paidAt'] ? $x['paidAt']->copy()->locale('id')->translatedFormat('j M Y H:i') : '-',
                'invoice'    => $r->invoice_id,
                'pemesan'    => $r->nama_pemesan,
                'tgl_datang' => $this->tgl($r->tanggal),
                'total'      => $this->rupiah($x['total']),
                'dp'         => $x['paidAt'] ? $this->rupiah($x['dp']) : '-',
                'pelunasan'  => $x['pelAt'] ? $this->rupiah($x['pel']) : '-',
                'sisa'       => $this->rupiah($sisaRow),
                'status'     => $status,
            ];
        });

        $footer = [
            'invoice'   => 'TOTAL',
            'dp'        => $this->rupiah($danaDp),
            'pelunasan' => $this->rupiah($danaPel),
            'sisa'      => $this->rupiah($sisa),
        ];

        return [
            'catatan' => 'Dana masuk = DP 50% (QRIS dinamis) + pelunasan 50% (tunai di kafe). DP dianggap hangus bila reservasi dibatalkan, atau melewati hari H tanpa invoice diterima operasional; DP hangus tetap tercatat sebagai dana masuk namun tidak ditagihkan sisanya. Transaksi pending dan DP tanpa tanggal bayar (paid_at kosong) dihitung berdasarkan tanggal reservasi dibuat.',
            'kpi'     => $kpi,
            'columns' => $columns,
            'rows'    => $rows,
            'footer'  => $footer,
            'fin'     => [
                'qris'       => [
                    'total'    => $this->rupiah($qrisRows->sum('dpIn')),
                    'count'    => $qrisRows->count(),
                    'verified' => $qrisRows->filter(fn ($x) => !empty($x['r']->payment_transaction_id))->count(),
                ],
                'tunai'      => ['total' => $this->rupiah($danaPel), 'count' => $tunaiRows->count()],
                'grafik'     => $g,
                'kedatangan' => $kedatangan,
                'periods'    => $periods,
                'chartMax'   => $chartMax,
                'chart'      => [
                    'labels'    => array_column($periods, 'label'),
                    'dp'        => array_column($periods, 'dp'),
                    'pelunasan' => array_column($periods, 'pelunasan'),
                ],
            ],
        ];
    }

    private function toCarbon($v): ?Carbon
    {
        try {
            return $v ? Carbon::parse($v) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** DP hangus: DP sudah dibayar, belum dilunasi, lalu batal ATAU lewat hari H tanpa invoice diterima operasional. */
    private function isHangus($r, ?Carbon $paidAt, ?Carbon $pelAt): bool
    {
        if (!$paidAt || $pelAt) {
            return false;
        }
        if ($this->isBatal($r)) {
            return true;
        }

        $lewatHariH = $r->tanggal && Carbon::parse($r->tanggal)->startOfDay()->lt(now()->startOfDay());

        return $lewatHariH && empty($r->operational_accepted_at);
    }

    private function loadMenus(): Collection
    {
        $q = Menu::query();
        if (method_exists(Menu::class, 'category')) {
            $q->with('category');
        } elseif (method_exists(Menu::class, 'kategori')) {
            $q->with('kategori');
        }

        return $q->get();
    }

    private function labelMeja($m): string
    {
        $kode = $m->kode_meja ?? $m->nama_meja ?? $m->getKey();
        $area = $m->area?->nama_area;

        return $area ? "{$kode} ({$area})" : (string) $kode;
    }

    private function kategoriMenu($m): string
    {
        return $m?->category?->name
            ?? $m?->kategori?->nama_kategori
            ?? $m?->kategori?->name
            ?? $m?->kategori
            ?? '-';
    }

    /* =====================================================================
     |  ITEM MENU (reservation_menus, fallback ke cart_data)
     * ===================================================================== */
    private function collectItems(Collection $reservations): Collection
    {
        if ($reservations->isEmpty()) {
            return collect();
        }

        $menuQuery = Menu::query();
        if (method_exists(Menu::class, 'category')) {
            $menuQuery->with('category');
        } elseif (method_exists(Menu::class, 'kategori')) {
            $menuQuery->with('kategori');
        }

        $menus  = $menuQuery->get();
        $byId   = $menus->keyBy('id');
        $byName = $menus->keyBy(fn ($m) => mb_strtolower(trim($m->name ?? $m->nama ?? '')));

        $getKategori = fn ($m) => $m?->category?->name
            ?? $m?->kategori?->nama_kategori
            ?? $m?->kategori?->name
            ?? $m?->kategori
            ?? '-';

        $detail = ReservationMenu::whereIn('reservation_id', $reservations->pluck('id'))
            ->get()
            ->groupBy('reservation_id');

        $items = collect();

        foreach ($reservations as $r) {
            if ($detail->has($r->id)) {
                foreach ($detail[$r->id] as $d) {
                    $m = $byId->get($d->menu_id);
                    $items->push([
                        'reservasi_id' => $r->id,
                        'nama'         => $m?->name ?? $m?->nama ?? '(Menu dihapus)',
                        'kategori'     => $getKategori($m),
                        'qty'          => (int) $d->qty,
                        'harga'        => (float) $d->harga_satuan,
                        'subtotal'     => (float) $d->subtotal,
                    ]);
                }
                continue;
            }

            foreach ($this->parseCartData($r->cart_data, $byId) as $row) {
                $m = $byName->get(mb_strtolower(trim($row['nama'])));
                $items->push([
                    'reservasi_id' => $r->id,
                    'nama'         => $row['nama'],
                    'kategori'     => $getKategori($m),
                    'qty'          => $row['qty'],
                    'harga'        => $row['harga'],
                    'subtotal'     => $row['subtotal'],
                ]);
            }
        }

        return $items;
    }

    private function parseCartData($raw, Collection $byId): array
    {
        $data = is_array($raw) ? $raw : json_decode((string) $raw, true);
        if (!is_array($data)) {
            return [];
        }
        if (isset($data['items']) && is_array($data['items'])) {
            $data = $data['items'];
        }

        $out = [];
        foreach ($data as $key => $row) {
            if (!is_array($row)) {
                continue;
            }

            $menuId = $row['menu_id'] ?? $row['id'] ?? (is_numeric($key) ? $key : null);
            $nama   = $row['name'] ?? $row['nama'] ?? $row['menu_name'] ?? $row['nama_menu'] ?? null;
            if (!$nama && $menuId && $byId->has($menuId)) {
                $nama = $byId[$menuId]->name ?? $byId[$menuId]->nama ?? null;
            }
            if (!$nama) {
                continue;
            }

            $qty   = (int) ($row['qty'] ?? $row['quantity'] ?? $row['jumlah'] ?? 1);
            $harga = (float) ($row['price'] ?? $row['harga'] ?? $row['harga_satuan'] ?? 0);
            if ($harga <= 0 && $menuId && $byId->has($menuId)) {
                $harga = (float) ($byId[$menuId]->price ?? $byId[$menuId]->harga ?? 0);
            }
            $subtotal = isset($row['subtotal']) ? (float) $row['subtotal'] : $qty * $harga;

            $out[] = ['nama' => (string) $nama, 'qty' => $qty, 'harga' => $harga, 'subtotal' => $subtotal];
        }

        return $out;
    }

    /* =====================================================================
     |  HELPER FORMAT
     * ===================================================================== */
    private function rupiah($v): string
    {
        return 'Rp ' . number_format((float) $v, 0, ',', '.');
    }

    private function tgl($v): string
    {
        return $v ? Carbon::parse($v)->locale('id')->translatedFormat('j M Y') : '-';
    }

    private function periodeLabel(Carbon $dari, Carbon $sampai): string
    {
        $a = $dari->copy()->locale('id')->translatedFormat('j F Y');
        $b = $sampai->copy()->locale('id')->translatedFormat('j F Y');

        return $a === $b ? $a : "{$a} s/d {$b}";
    }

    private function namaMeja($r): string
    {
        $kode = $r->meja?->kode_meja ?? $r->meja?->nama_meja ?? ($r->meja_id ?: '-');
        $area = $r->meja?->area?->nama_area;

        return $area ? "{$kode} ({$area})" : (string) $kode;
    }
}