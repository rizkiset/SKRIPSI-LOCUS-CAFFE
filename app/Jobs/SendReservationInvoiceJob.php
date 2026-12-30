<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Services\InvoicePdfService;
use App\Services\WhatsAppMarketingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendReservationInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(public int $reservationId)
    {
    }

    public function handle(
        InvoicePdfService $pdfService,
        WhatsAppMarketingService $waService
    ): void {
        $reservation = DB::transaction(function () {
            $res = Reservation::where('id', $this->reservationId)
                ->lockForUpdate()
                ->first();

            if (!$res) {
                return null;
            }

            $alreadySent = !empty($res->wa_invoice_sent_at) || $res->wa_invoice_status === 'sent';

            if ($res->status !== 'Lunas' || $alreadySent) {
                return null;
            }

            return $res;
        });

        if (!$reservation) {
            return;
        }

        try {
            $pdfFullPath = $pdfService->generateAndStore($reservation);
            $sent        = $waService->sendInvoicePdf($reservation, $pdfFullPath);

            if (!$sent) {
                throw new \RuntimeException('Provider WhatsApp mengembalikan respons gagal.');
            }

            $isMock = config('services.whatsapp.driver', 'log') === 'log';

            $reservation->update([
                'wa_invoice_sent_at' => now(),
                'wa_invoice_status'  => $isMock ? 'mocked' : 'sent',
                'wa_invoice_error'   => null,
            ]);
        } catch (Throwable $e) {
            $reservation->update([
                'wa_invoice_status' => 'failed',
                'wa_invoice_error'  => mb_substr($e->getMessage(), 0, 1000),
            ]);

            Log::error("Gagal kirim WA invoice {$reservation->invoice_id}: " . $e->getMessage());
            throw $e; // agar queue melakukan retry
        }
    }
}