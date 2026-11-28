<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Reservation;
use App\Models\Setting;

class ReservasiController extends Controller
{
    /**
     * Halaman Daftar Reservasi (+ pencarian nama / no. WhatsApp / tanggal)
     * dan serah terima PDF ke Operasional.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tglCari = (string) $request->query('tanggal', '');
        if ($tglCari !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglCari)) {
            $tglCari = '';
        }
        $sedangCari = ($q !== '' || $tglCari !== '');

        $queryReservasi = Reservation::with('meja')->latest();

        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $inti = preg_replace('/^(0|62)/', '', preg_replace('/\D/', '', $q));

            $queryReservasi->where(function ($w) use ($like, $inti) {
                $w->where('nama_pemesan', 'like', $like);
                if ($inti !== '') {
                    $w->orWhere('whatsapp', 'like', '%' . $inti . '%');
                }
            });
        }

        if ($tglCari !== '') {
            $queryReservasi->whereDate('tanggal', $tglCari);
        }

        $recentReservations = $queryReservasi->limit($sedangCari ? 100 : 50)->get();

        // Pastikan setiap reservasi memiliki token unik untuk link PDF & Konfirmasi Operasional
        foreach ($recentReservations as $res) {
            if (empty($res->operational_token)) {
                $res->operational_token = Str::random(40);
                $res->save();
            }
        }

        // Pengaturan WhatsApp Pengirim (Marketing) & Penerima (Operasional) dari Super Admin
        $waMarketing        = Setting::getValue('wa_marketing', '');
        $namaPicMarketing   = Setting::getValue('nama_pic_marketing', 'Tim Marketing');
        $waOperasional      = Setting::getValue('wa_operasional', '');
        $namaPicOperasional = Setting::getValue('nama_pic_operasional', 'PIC Operasional');

        return view('admin.daftar_reservasi.index', compact(
            'recentReservations', 'q', 'tglCari', 'sedangCari',
            'waMarketing', 'namaPicMarketing', 'waOperasional', 'namaPicOperasional'
        ));
    }
}