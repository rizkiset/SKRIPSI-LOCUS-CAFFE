<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('dp_amount', 12, 2)->default(0)->after('total_price');   // nominal DP yang ditagihkan
            $table->string('payment_order_id')->nullable()->index()->after('status'); // order_id yang dikirim ke Midtrans
            $table->string('payment_transaction_id')->nullable()->after('payment_order_id'); // transaction_id dari Midtrans
            $table->text('qr_string')->nullable()->after('payment_transaction_id');   // isi QRIS (teks)
            $table->text('qr_url')->nullable()->after('qr_string');                   // URL gambar QR dari Midtrans
            $table->timestamp('payment_expires_at')->nullable()->after('qr_url');     // batas waktu bayar
            $table->timestamp('paid_at')->nullable()->after('payment_expires_at');    // waktu pembayaran berhasil
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'dp_amount',
                'payment_order_id',
                'payment_transaction_id',
                'qr_string',
                'qr_url',
                'payment_expires_at',
                'paid_at',
            ]);
        });
    }
};