<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendReservationInvoiceJob;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production', false);

            // Notification otomatis memverifikasi data ke server Midtrans
            $notif = new \Midtrans\Notification();

            $transactionStatus = $notif->transaction_status;
            $fraudStatus       = $notif->fraud_status ?? null;
            $orderId           = $notif->order_id;
            $transactionId     = $notif->transaction_id ?? null;

            $shouldDispatchInvoice = false;
            $reservationId = null;

            DB::transaction(function () use (
                $orderId,
                $transactionStatus,
                $fraudStatus,
                $transactionId,
                &$shouldDispatchInvoice,
                &$reservationId
            ) {
                $reservation = Reservation::where('invoice_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$reservation) {
                    Log::warning("Midtrans notif: order {$orderId} tidak ditemukan.");
                    $reservationId = null;
                    return;
                }

                $reservationId = $reservation->id;

                // Jangan timpa reservasi yang sudah Lunas dengan status lain
                if ($reservation->status === 'Lunas') {
                    $shouldDispatchInvoice = empty($reservation->wa_invoice_sent_at)
                        && $reservation->wa_invoice_status !== 'sent';
                    return;
                }

                $isPaid = false;

                // Logika perubahan status berdasarkan notifikasi Midtrans
                if ($transactionStatus === 'capture') {
                    if ($fraudStatus === 'challenge') {
                        $reservation->status = 'Challenge';
                    } elseif ($fraudStatus === 'accept') {
                        $reservation->status = 'Lunas';
                        $isPaid = true;
                    }
                } elseif ($transactionStatus === 'settlement') {
                    $reservation->status = 'Lunas';
                    $isPaid = true;
                } elseif ($transactionStatus === 'pending') {
                    $reservation->status = 'Pending';
                } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                    $reservation->status = 'Dibatalkan';
                }

                if ($isPaid) {
                    $reservation->paid_at = now();
                }

                $reservation->payment_order_id = $orderId;
                if ($transactionId) {
                    $reservation->payment_transaction_id = $transactionId;
                }

                if (Schema::hasColumn('reservations', 'payment_status')) {
                    $reservation->payment_status = $isPaid ? 'paid' : 'pending';
                }

                $reservation->save();

                if ($isPaid && empty($reservation->wa_invoice_sent_at) && $reservation->wa_invoice_status !== 'sent') {
                    $shouldDispatchInvoice = true;
                }
            });

            if ($reservationId === null) {
                // 200 supaya Midtrans tidak retry terus untuk order yang memang tidak ada
                return response()->json(['message' => 'Reservation not found'], 200);
            }

            if ($shouldDispatchInvoice) {
                SendReservationInvoiceJob::dispatch($reservationId)->afterCommit();
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal error'], 500);
        }
    }
}