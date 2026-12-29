<?php

namespace App\Console\Commands;

use App\Jobs\SendReservationInvoiceJob;
use App\Models\Reservation;
use Illuminate\Console\Command;

class TestWhatsAppInvoice extends Command
{
    protected $signature = 'wa:test-invoice {invoice_id : Kode invoice, misal INV-XXXX} {--sync : Jalankan langsung tanpa queue}';

    protected $description = 'Uji pengiriman WhatsApp invoice PDF untuk reservasi yang sudah Lunas';

    public function handle(): int
    {
        $invoiceId = (string) $this->argument('invoice_id');
        $reservation = Reservation::where('invoice_id', $invoiceId)->first();

        if (!$reservation) {
            $this->error("Reservasi dengan invoice_id '{$invoiceId}' tidak ditemukan.");
            return self::FAILURE;
        }

        if ($reservation->status !== 'Lunas') {
            $this->warn("Status reservasi '{$invoiceId}' masih '{$reservation->status}' (bukan 'Lunas').");
            return self::FAILURE;
        }

        if ($this->option('sync')) {
            SendReservationInvoiceJob::dispatchSync($reservation->id);
            $this->info("Job dijalankan sinkron (sync) untuk {$invoiceId}. Cek storage/app/invoices & laravel.log.");
        } else {
            SendReservationInvoiceJob::dispatch($reservation->id);
            $this->info("Job masuk antrean (queue) untuk {$invoiceId}. Pastikan queue:work berjalan.");
        }

        return self::SUCCESS;
    }
}