<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Reservation;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OperationalValidationController extends Controller
{
    public function show(string $token)
    {
        $reservation = Reservation::where('operational_token', $token)->firstOrFail();

        $meja = Meja::with('area')
            ->where('id', $reservation->meja_id)
            ->orWhere('kode_meja', $reservation->meja_id)
            ->first();

        $menus = $this->parseCartData($reservation->cart_data);

        $waMarketing        = Setting::getValue('wa_marketing', '-');
        $namaPicMarketing   = Setting::getValue('nama_pic_marketing', 'Tim Marketing Locus Caffe');
        $namaPicOperasional = Setting::getValue('nama_pic_operasional', 'PIC Operasional');

        return view('operational.confirm', compact(
            'reservation',
            'meja',
            'menus',
            'waMarketing',
            'namaPicMarketing',
            'namaPicOperasional'
        ));
    }

    public function confirm(Request $request, string $token)
    {
        $reservation = Reservation::where('operational_token', $token)->firstOrFail();

        if ($reservation->operational_status === 'Diterima Operasional') {
            return back()->with('success', 'Orderan ini sudah dikonfirmasi diterima sebelumnya.');
        }

        $request->validate([
            'operational_pic_name' => 'required|string|max:100',
        ], [
            'operational_pic_name.required' => 'Silakan isi nama staf operasional yang menerima orderan.',
        ]);

        $reservation->update([
            'operational_status'      => 'Diterima Operasional',
            'operational_pic_name'    => $request->operational_pic_name,
            'operational_accepted_at' => now(),
        ]);

        return back()->with('success', 'Validasi berhasil! Orderan telah tercatat diterima oleh pihak operasional.');
    }

    public function downloadPdf(string $token)
    {
        $reservation = Reservation::where('operational_token', $token)->firstOrFail();

        $meja = Meja::with('area')
            ->where('id', $reservation->meja_id)
            ->orWhere('kode_meja', $reservation->meja_id)
            ->first();

        $menus = $this->parseCartData($reservation->cart_data);

        $waMarketing        = Setting::getValue('wa_marketing', '-');
        $namaPicMarketing   = Setting::getValue('nama_pic_marketing', 'Tim Marketing Locus Caffe');
        $waOperasional      = Setting::getValue('wa_operasional', '-');
        $namaPicOperasional = Setting::getValue('nama_pic_operasional', 'PIC Operasional');
        $confirmUrl         = route('operational.confirm.show', $reservation->operational_token);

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
}