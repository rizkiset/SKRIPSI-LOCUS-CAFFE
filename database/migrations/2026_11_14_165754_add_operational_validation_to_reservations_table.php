<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('operational_token', 64)->nullable()->unique()->after('status');
            $table->string('operational_status')->default('Belum Dikirim')->after('operational_token');
            $table->string('operational_pic_name')->nullable()->after('operational_status');
            $table->timestamp('operational_sent_at')->nullable()->after('operational_pic_name');
            $table->timestamp('operational_accepted_at')->nullable()->after('operational_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'operational_token',
                'operational_status',
                'operational_pic_name',
                'operational_sent_at',
                'operational_accepted_at',
            ]);
        });
    }
};