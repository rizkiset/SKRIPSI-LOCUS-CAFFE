<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('kode_area');
            $table->string('fasilitas_1')->nullable()->after('gambar');
            $table->string('fasilitas_2')->nullable()->after('fasilitas_1');
            $table->string('fasilitas_3')->nullable()->after('fasilitas_2');
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn(['gambar', 'fasilitas_1', 'fasilitas_2', 'fasilitas_3']);
        });
    }
};