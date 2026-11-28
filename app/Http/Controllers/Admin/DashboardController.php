<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Reservation;
use App\Models\Meja;
use App\Models\Activity;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Nilai status yang dianggap batal.
     */
    private const STATUS_BATAL = ['Batal', 'Dibatalkan', 'Kedaluwarsa', 'Expired'];

    /**
     * Menampilkan Dashboard Operasional Realtime (Khusus Hari Ini)
     */
    public function index(Request $request)
    {
        $today    = Carbon::today();
        $todayStr = $today->toDateString();

        // Ambil reservasi khusus jadwal HARI INI
        $todayReservations = Reservation::with('meja.area')
            ->whereDate('tanggal', $todayStr)
            ->orderBy('jam_kedatangan')
            ->get();

        // KPI Operasional Hari Ini
        $reservasiHariIni = $todayReservations->count();
        $statusMenunggu   = $todayReservations->where('status', 'Menunggu DP')->count();
        $statusLunas      = $todayReservations->where('status', 'Lunas')->count();
        $batalHariIni     = $todayReservations->whereIn('status', self::STATUS_BATAL)->count();

        // Pendapatan yang dibayar masuk hari ini (berdasarkan paid_at atau fallback created_at)
        $pendapatanMasukHariIni = Reservation::where('status', 'Lunas')
            ->where(function ($q) use ($todayStr) {
                $q->whereDate('paid_at', $todayStr)
                  ->orWhere(function ($sub) use ($todayStr) {
                      $sub->whereNull('paid_at')->whereDate('created_at', $todayStr);
                  });
            })
            ->sum('total_price');

        // Total nilai pesanan lunas untuk jadwal kedatangan hari ini
        $nilaiPesananHariIni = $todayReservations
            ->where('status', 'Lunas')
            ->sum('total_price');

        // Tren 7 hari terakhir (berdasarkan tanggal reservasi)
        $start = $today->copy()->subDays(6);
        $perHari = Reservation::whereBetween('tanggal', [$start->toDateString(), $todayStr])
            ->whereNotIn('status', self::STATUS_BATAL)
            ->get()
            ->groupBy(fn ($r) => Carbon::parse($r->tanggal)->toDateString());

        $trend = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $start->copy()->addDays($i);
            $rows = $perHari->get($d->toDateString(), collect());
            $trend[] = [
                'label'        => $d->locale('id')->translatedFormat('D'),
                'is_today'     => $d->isSameDay($today),
                'reservations' => $rows->count(),
                'revenue'      => $rows->where('status', 'Lunas')->sum('total_price'),
            ];
        }

        // ===== Status meja realtime saat ini: kosong / dipesan / terisi =====
        $mejaDb   = Meja::orderBy('kode_meja')->get();
        $idKeKode = $mejaDb->mapWithKeys(fn ($m) => [(string) $m->id => (string) $m->kode_meja])->all();

        $resolveKey = function ($mejaId) use ($idKeKode) {
            $mejaId = (string) $mejaId;
            return $idKeKode[$mejaId] ?? $mejaId;
        };

        $daftarMeja = [];
        foreach ($mejaDb as $m) {
            $daftarMeja[(string) $m->kode_meja] = [
                'key'       => (string) $m->kode_meja,
                'label'     => (string) ($m->kode_meja ?: $m->nama_meja),
                'nama'      => $m->nama_meja,
                'kapasitas' => $m->kapasitas,
            ];
        }

        foreach ($todayReservations as $r) {
            $k = $resolveKey($r->meja_id);
            if ($k !== '' && !isset($daftarMeja[$k])) {
                $daftarMeja[$k] = ['key' => $k, 'label' => $k, 'nama' => null, 'kapasitas' => null];
            }
        }
        ksort($daftarMeja);
        $daftarMeja = array_values($daftarMeja);

        $jadwalMeja = $todayReservations
            ->reject(fn ($r) => in_array($r->status, self::STATUS_BATAL))
            ->sortBy('jam_kedatangan')
            ->groupBy(fn ($r) => $resolveKey($r->meja_id));

        $nowMin     = now()->hour * 60 + now()->minute;
        $statusMeja = [];
        $hitungMeja = ['kosong' => 0, 'dipesan' => 0, 'terisi' => 0];

        foreach ($daftarMeja as $m) {
            $state = 'kosong';
            foreach ($jadwalMeja->get($m['key'], collect()) as $r) {
                $s = $this->toMinutes($r->jam_kedatangan);
                $e = $this->toMinutes($r->jam_selesai);
                if ($nowMin >= $s && $nowMin < $e) {
                    $state = 'terisi';
                    break;
                }
                if ($s > $nowMin) {
                    $state = 'dipesan';
                }
            }
            $statusMeja[$m['key']] = $state;
            $hitungMeja[$state]++;
        }

        $totalMeja = count($daftarMeja);
        $okupansi  = $totalMeja > 0
            ? round(($hitungMeja['terisi'] + $hitungMeja['dipesan']) / $totalMeja * 100)
            : 0;

        // Pengaturan WhatsApp Pengirim (Marketing) & Penerima (Operasional) dari Super Admin
        $waMarketing        = Setting::getValue('wa_marketing', '');
        $namaPicMarketing   = Setting::getValue('nama_pic_marketing', 'Tim Marketing');
        $waOperasional      = Setting::getValue('wa_operasional', '');
        $namaPicOperasional = Setting::getValue('nama_pic_operasional', 'PIC Operasional');

        return view('admin.dashboard', compact(
            'todayReservations',
            'reservasiHariIni',
            'statusMenunggu',
            'statusLunas',
            'batalHariIni',
            'pendapatanMasukHariIni',
            'nilaiPesananHariIni',
            'totalMeja',
            'okupansi',
            'trend',
            'daftarMeja',
            'jadwalMeja',
            'statusMeja',
            'hitungMeja',
            'waMarketing',
            'namaPicMarketing',
            'waOperasional',
            'namaPicOperasional'
        ));
    }

    /**
     * Fitur Cetak PDF (Dilengkapi Token & Hyperlink Validasi Operasional)
     */
    public function cetakPdf($id)
    {
        $reservation = Reservation::with('meja')->findOrFail($id);

        if (empty($reservation->operational_token)) {
            $reservation->operational_token = Str::random(40);
            $reservation->save();
        }

        $meja = $reservation->meja ?? Meja::with('area')
            ->where('id', $reservation->meja_id)
            ->orWhere('kode_meja', $reservation->meja_id)
            ->first();

        $menus = $this->parseCartData($reservation->cart_data);

        $waMarketing        = Setting::getValue('wa_marketing', '-');
        $namaPicMarketing   = Setting::getValue('nama_pic_marketing', 'Tim Marketing Locus Caffe');
        $waOperasional      = Setting::getValue('wa_operasional', '-');
        $namaPicOperasional = Setting::getValue('nama_pic_operasional', 'PIC Operasional');
        $confirmUrl         = route('operational.confirm.show', $reservation->operational_token);

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Mencetak PDF Invoice Reservasi ID: ' . $reservation->invoice_id
        ]);

        $pdf = Pdf::loadView('admin.reservasi.pdf', compact(
            'reservation',
            'meja',
            'menus',
            'waMarketing',
            'namaPicMarketing',
            'waOperasional',
            'namaPicOperasional',
            'confirmUrl'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $reservation->invoice_id . '.pdf');
    }

    /**
     * Menandai Invoice PDF Sudah Dikirim ke Pihak Operasional via WhatsApp
     */
    public function kirimOperasional($id)
    {
        $reservation = Reservation::findOrFail($id);

        if (empty($reservation->operational_token)) {
            $reservation->operational_token = Str::random(40);
        }

        if ($reservation->operational_status !== 'Diterima Operasional') {
            $reservation->operational_status  = 'Menunggu Konfirmasi';
            $reservation->operational_sent_at = now();
        }

        $reservation->save();

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Mengirim PDF Invoice ke Operasional untuk Reservasi ID: ' . $reservation->invoice_id
        ]);

        return back()->with('success', 'Status serah terima untuk ' . $reservation->invoice_id . ' ditandai sudah dikirim ke Operasional.');
    }

    private function parseCartData($raw): array
    {
        $data = $raw;
        $attempts = 0;

        while (is_string($data) && $attempts < 3) {
            $decoded = json_decode($data, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $data = $decoded;
            $attempts++;
        }

        return is_array($data) ? $data : [];
    }

    private function toMinutes(?string $time): int
    {
        if (!$time) {
            return 0;
        }
        $parts = preg_split('/[:.]/', trim($time));
        return ((int) ($parts[0] ?? 0)) * 60 + ((int) ($parts[1] ?? 0));
    }
}