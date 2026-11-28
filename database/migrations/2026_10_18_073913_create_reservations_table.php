<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id')->unique();
            $table->date('tanggal');
            $table->string('jam_kedatangan');
            $table->string('jam_selesai');
            $table->string('meja_id');
            $table->text('cart_data'); // Menyimpan data menu dalam format JSON
            $table->decimal('total_price', 12, 2);
            $table->string('nama_pemesan');
            $table->string('whatsapp');
            $table->text('catatan')->nullable();
            $table->string('status')->default('Lunas'); // Status pembayaran / reservasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};