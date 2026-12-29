<?php

namespace App\Services;

use App\Models\Meja;
use App\Models\Reservation;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoicePdfService
{
    /**
     * Bangun objek DomPDF dari invoice_id
     */
    public function buildPdf(string $invoiceId, array $sessionData = [])
    {
        $reservation = Reservation::with(['meja.area'])
            ->where('invoice_id', $invoiceId)
            ->first();

        $meja = null;
        if ($reservation && !empty($reservation->meja_id)) {
            $meja = Meja::with('area')->where('kode_meja', $reservation->meja_id)->first();

            if (!$meja && is_numeric($reservation->meja_id)) {
                $meja = Meja::with('area')->find($reservation->meja_id);
            }

            if (!$meja) {
                $meja = $reservation->meja;
            }
        }

        // Ambil daftar menu secara fleksibel (relasi, kolom JSON, atau session)
        $rawItems = [];
        if ($reservation) {
            foreach (['reservationItems', 'details', 'menus'] as $rel) {
                if (method_exists($reservation, $rel)) {
                    $reservation->load($rel);
                    $rawItems = $reservation->$rel;
                    break;
                }
            }

            if (empty($rawItems) || count($rawItems) === 0) {
                foreach (['cart_data', 'items', 'menu_items', 'menus', 'orders', 'pesanan', 'cart'] as $col) {
                    $val = $reservation->getAttribute($col);
                    if (!empty($val)) {
                        $rawItems = is_string($val) ? json_decode($val, true) : $val;
                        break;
                    }
                }
            }
        }

        if (empty($rawItems)) {
            $rawItems = $sessionData['cart'] ?? $sessionData['items'] ?? $sessionData['menus'] ?? [];
        }

        $orderedItems = [];
        foreach ($rawItems as $item) {
            if (is_object($item)) {
                $menuObj = $item->menu ?? null;
                $orderedItems[] = [
                    'name'  => $menuObj->name ?? $menuObj->nama_menu ?? $item->name ?? $item->nama_menu ?? $item->menu_name ?? 'Menu',
                    'qty'   => (int) ($item->quantity ?? $item->qty ?? $item->jumlah ?? 1),
                    'price' => (float) ($item->price ?? $item->harga ?? $menuObj->price ?? $menuObj->harga ?? 0),
                ];
            } elseif (is_array($item)) {
                $orderedItems[] = [
                    'name'  => $item['name'] ?? $item['nama_menu'] ?? $item['menu_name'] ?? 'Menu',
                    'qty'   => (int) ($item['qty'] ?? $item['quantity'] ?? $item['jumlah'] ?? 1),
                    'price' => (float) ($item['price'] ?? $item['harga'] ?? 0),
                ];
            }
        }

        $cafeName  = Setting::getValue('cafe_name', 'Locus Caffe');
        $cafeLogo  = Setting::getValue('cafe_logo');
        $dpPercent = (int) Setting::getValue('dp_percentage', 50);

        $logoBase64 = null;
        if (!empty($cafeLogo) && file_exists(public_path('storage/' . $cafeLogo))) {
            $path = public_path('storage/' . $cafeLogo);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return Pdf::loadView('reservation.invoice_pdf', [
            'invoiceId'    => $invoiceId,
            'reservation'  => $reservation,
            'meja'         => $meja,
            'orderedItems' => $orderedItems,
            'sessionData'  => $sessionData,
            'cafeName'     => $cafeName,
            'logoBase64'   => $logoBase64,
            'dpPercent'    => $dpPercent,
        ])->setPaper('a5', 'portrait');
    }

    /**
     * Simpan PDF ke storage/app/invoices/ dan kembalikan full path-nya
     */
    public function generateAndStore(Reservation $reservation): string
    {
        $pdf = $this->buildPdf($reservation->invoice_id);
        $relativePath = 'invoices/Invoice-' . $reservation->invoice_id . '.pdf';

        Storage::disk('local')->put($relativePath, $pdf->output());

        return Storage::disk('local')->path($relativePath);
    }

    /**
     * Untuk tombol Download Invoice di Page 7
     */
    public function streamDownload(string $invoiceId, array $sessionData = [])
    {
        return $this->buildPdf($invoiceId, $sessionData)
            ->download('Invoice-' . $invoiceId . '.pdf');
    }
}