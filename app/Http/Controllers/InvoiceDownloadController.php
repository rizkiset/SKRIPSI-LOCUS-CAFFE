<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceDownloadController extends Controller
{
    public function download(string $invoice): StreamedResponse
    {
        $reservation = Reservation::where('invoice_id', $invoice)->firstOrFail();

        $candidates = [
            'private/invoices/Invoice-' . $reservation->invoice_id . '.pdf',
            'invoices/Invoice-' . $reservation->invoice_id . '.pdf',
        ];

        foreach ($candidates as $relativePath) {
            if (Storage::disk('local')->exists($relativePath)) {
                return Storage::disk('local')->download(
                    $relativePath,
                    'Invoice-' . $reservation->invoice_id . '.pdf',
                    ['Content-Type' => 'application/pdf']
                );
            }
        }

        abort(404, 'File PDF invoice belum tersedia.');
    }
}