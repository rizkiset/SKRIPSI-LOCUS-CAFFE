<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class WhatsAppMarketingService
{
    public function sendInvoicePdf(Reservation $reservation, string $pdfFullPath): bool
    {
        $senderNumber = (string) Setting::getValue('wa_marketing', '');
        $senderName   = (string) Setting::getValue('nama_pic_marketing', 'Tim Marketing Locus Caffe');
        $targetPhone  = $this->normalizePhone((string) $reservation->whatsapp);

        if ($targetPhone === '') {
            Log::warning("WA invoice dilewati: nomor customer kosong untuk {$reservation->invoice_id}");
            return false;
        }

        if (!is_file($pdfFullPath)) {
            Log::error("File PDF invoice tidak ditemukan untuk {$reservation->invoice_id}: {$pdfFullPath}");
            return false;
        }

        $invoiceUrl = $this->buildInvoiceDownloadUrl($reservation);
        $caption    = $this->buildCaption($reservation, $senderName, $senderNumber, $invoiceUrl);
        $driver     = (string) config('services.whatsapp.driver', 'log');

        if ($driver === 'log') {
            Log::info('[LOCAL WA MOCK] Kirim invoice PDF', [
                'sender_phone' => $senderNumber,
                'sender_name'  => $senderName,
                'to'           => $targetPhone,
                'invoice_id'   => $reservation->invoice_id,
                'invoice_url'  => $invoiceUrl,
                'pdf_path'     => $pdfFullPath,
                'pdf_exists'   => true,
                'message'      => $caption,
            ]);

            return true;
        }

        if ($driver !== 'fonnte') {
            Log::error("Driver WA tidak didukung: {$driver}");
            return false;
        }

        $endpoint = (string) (config('services.whatsapp.endpoint') ?: 'https://api.fonnte.com/send');
        $token    = (string) config('services.whatsapp.token');
        $sendFile = (bool) config('services.whatsapp.fonnte_send_file', true);

        if ($token === '') {
            Log::error('WA_TOKEN Fonnte belum diisi.');
            return false;
        }

        $payload = [
            'target'  => $targetPhone,
            'message' => $caption,
        ];

        $handle = null;

        try {
            $request = Http::withHeaders([
                    'Authorization' => $token,
                ])
                ->timeout(30)
                ->retry(2, 1000);

            if ($sendFile) {
                $handle = fopen($pdfFullPath, 'r');
                if ($handle === false) {
                    Log::error("Gagal membuka file PDF invoice untuk {$reservation->invoice_id}: {$pdfFullPath}");
                    return false;
                }

                $request = $request->attach('file', $handle, basename($pdfFullPath));
            }

            $response = $request->post($endpoint, $payload);
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        if (!$response->successful()) {
            Log::error("Gagal kirim PDF via Fonnte untuk {$reservation->invoice_id}: " . $response->body());
            return false;
        }

        $data = $response->json();
        if (is_array($data) && array_key_exists('status', $data) && $data['status'] === false) {
            Log::error("Fonnte menolak pengiriman {$reservation->invoice_id}: " . $response->body());
            return false;
        }

        Log::info('[FONNTE] Invoice PDF terkirim', [
            'sender_phone' => $senderNumber,
            'to'           => $targetPhone,
            'invoice_id'   => $reservation->invoice_id,
            'invoice_url'  => $invoiceUrl,
            'send_file'    => $sendFile,
            'response'     => $data ?? $response->body(),
        ]);

        return true;
    }

    private function buildInvoiceDownloadUrl(Reservation $reservation): string
    {
        $overrideBaseUrl = rtrim((string) config('services.whatsapp.download_base_url', ''), '/');

        if (Route::has('invoice.download')) {
            if ($overrideBaseUrl !== '') {
                $previousRoot = URL::formatRoot('', $overrideBaseUrl);
                URL::forceRootUrl($overrideBaseUrl);

                try {
                    return URL::temporarySignedRoute(
                        'invoice.download',
                        now()->addDays(7),
                        ['invoice' => $reservation->invoice_id]
                    );
                } finally {
                    URL::forceRootUrl(null);
                    unset($previousRoot);
                }
            }

            return URL::temporarySignedRoute(
                'invoice.download',
                now()->addDays(7),
                ['invoice' => $reservation->invoice_id]
            );
        }

        $baseUrl = $overrideBaseUrl !== ''
            ? $overrideBaseUrl
            : rtrim((string) config('app.url'), '/');

        return $baseUrl . '/invoice/' . urlencode((string) $reservation->invoice_id) . '/pdf';
    }

    private function buildCaption(
        Reservation $reservation,
        string $senderName,
        string $senderNumber,
        string $invoiceUrl
    ): string {
        $senderLine = $senderNumber !== '' ? " (WA: {$senderNumber})" : '';

        return implode("\n", [
            "Halo *{$reservation->nama_pemesan}*,",
            "Pembayaran DP reservasi *LOCUS CAFFE* sudah *Lunas*.",
            "Invoice: *{$reservation->invoice_id}*",
            "Dari: *{$senderName}*{$senderLine}",
            '',
            'Unduh PDF Invoice:',
            $invoiceUrl,
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (!str_starts_with($digits, '62')) {
            return '62' . $digits;
        }

        return $digits;
    }
}