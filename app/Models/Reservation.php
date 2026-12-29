<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'tanggal',
        'jam_kedatangan',
        'jam_selesai',
        'meja_id',
        'cart_data',
        'total_price',
        'nama_pemesan',
        'whatsapp',
        'catatan',
        'status',
        'operational_token',
        'operational_status',
        'operational_pic_name',
        'operational_sent_at',
        'operational_accepted_at',
        // --- Pembayaran DP (Midtrans) ---
        'dp_amount',
        'pelunasan_amount',
        'payment_order_id',
        'payment_transaction_id',
        'qr_string',
        'qr_url',
        'payment_expires_at',
        'paid_at',
        'pelunasan_at',
        // --- Notifikasi WA Invoice ---
        'wa_invoice_sent_at',
        'wa_invoice_status',
        'wa_invoice_error',
    ];

    protected $casts = [
        'operational_sent_at'     => 'datetime',
        'operational_accepted_at' => 'datetime',
        'payment_expires_at'      => 'datetime',
        'paid_at'                 => 'datetime',
        'pelunasan_at'            => 'datetime',
        'wa_invoice_sent_at'      => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            if (empty($reservation->operational_token)) {
                $reservation->operational_token = Str::random(40);
            }
            if (empty($reservation->operational_status)) {
                $reservation->operational_status = 'Belum Dikirim';
            }
        });
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }
}