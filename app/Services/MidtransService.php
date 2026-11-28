<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Pembungkus Midtrans Core API (QRIS).
 * Server Key dibaca dari .env lewat config/services.php.
 */
class MidtransService
{
    private string $serverKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key');
        $this->baseUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        if ($this->serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env (lalu jalankan php artisan config:clear).');
        }
    }

    /**
     * Membuat QRIS dinamis. gross_amount = nominal DP (rupiah, tanpa desimal).
     *
     * @param  array{name?:string, phone?:string}  $customer
     * @return array{order_id:string, transaction_id:?string, status:?string, qr_string:?string, qr_url:?string, expiry_time:?string, raw:array}
     */
    public function chargeQris(string $orderId, int $amount, array $customer = [], int $expiryMinutes = 15): array
    {
        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $amount,
            ],
            'item_details' => [[
                'id'       => 'DP-' . $orderId,
                'price'    => $amount,
                'quantity' => 1,
                'name'     => 'DP Reservasi Locus Caffe',
            ]],
            'qris' => ['acquirer' => 'gopay'],
            'custom_expiry' => [
                'expiry_duration' => $expiryMinutes,
                'unit'            => 'minute',
            ],
        ];

        $customerDetails = array_filter([
            'first_name' => $customer['name'] ?? null,
            'phone'      => $customer['phone'] ?? null,
        ]);
        if ($customerDetails) {
            $payload['customer_details'] = $customerDetails;
        }

        $json = $this->request('post', '/v2/charge', $payload);

        return [
            'order_id'       => $orderId,
            'transaction_id' => $json['transaction_id'] ?? null,
            'status'         => $json['transaction_status'] ?? null,
            'qr_string'      => $json['qr_string'] ?? null,
            'qr_url'         => data_get(collect($json['actions'] ?? [])->firstWhere('name', 'generate-qr-code'), 'url'),
            'expiry_time'    => $json['expiry_time'] ?? null,
            'raw'            => $json,
        ];
    }

    /** Cek status transaksi di Midtrans (pending / settlement / expire / cancel / deny). */
    public function status(string $orderId): array
    {
        return $this->request('get', "/v2/{$orderId}/status");
    }

    /** Mematikan QR yang belum dibayar (dipakai saat reservasi kedaluwarsa). Tidak melempar error bila gagal. */
    public function expire(string $orderId): array
    {
        return $this->request('post', "/v2/{$orderId}/expire", [], false);
    }

    /** Membatalkan transaksi pending. Tidak melempar error bila gagal. */
    public function cancel(string $orderId): array
    {
        return $this->request('post', "/v2/{$orderId}/cancel", [], false);
    }

    /**
     * Verifikasi signature notifikasi (webhook) dari Midtrans:
     * SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function isValidSignature(array $notification): bool
    {
        $expected = hash('sha512',
            ($notification['order_id'] ?? '') .
            ($notification['status_code'] ?? '') .
            ($notification['gross_amount'] ?? '') .
            $this->serverKey
        );

        return hash_equals($expected, (string) ($notification['signature_key'] ?? ''));
    }

    private function request(string $method, string $path, array $data = [], bool $strict = true): array
    {
        $http = Http::withBasicAuth($this->serverKey, '')->acceptJson()->timeout(20);
        $url  = $this->baseUrl . $path;

        $response = $method === 'post' ? $http->post($url, $data) : $http->get($url);
        $json = $response->json() ?? [];

        $code = (string) ($json['status_code'] ?? $response->status());

        if ($strict && !in_array($code, ['200', '201', '202'], true)) {
            $detail = $json['status_message'] ?? $response->body();
            if (!empty($json['validation_messages'])) {
                $detail .= ' | ' . json_encode($json['validation_messages']);
            }
            throw new RuntimeException("Midtrans menolak permintaan ({$code}): {$detail}");
        }

        return $json;
    }
}