<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('pelunasan_amount', 12, 2)->default(0)->after('dp_amount');   // nominal pelunasan 50% (tunai di kafe)
            $table->timestamp('pelunasan_at')->nullable()->after('paid_at');              // waktu pelunasan dicatat admin
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['pelunasan_amount', 'pelunasan_at']);
        });
    }
};