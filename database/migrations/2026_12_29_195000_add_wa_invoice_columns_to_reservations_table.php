<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'wa_invoice_sent_at')) {
                $table->timestamp('wa_invoice_sent_at')->nullable()->after('pelunasan_at');
            }
            if (!Schema::hasColumn('reservations', 'wa_invoice_status')) {
                $table->string('wa_invoice_status', 30)->nullable()->after('wa_invoice_sent_at');
            }
            if (!Schema::hasColumn('reservations', 'wa_invoice_error')) {
                $table->text('wa_invoice_error')->nullable()->after('wa_invoice_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('reservations', 'wa_invoice_error') ? 'wa_invoice_error' : null,
                Schema::hasColumn('reservations', 'wa_invoice_status') ? 'wa_invoice_status' : null,
                Schema::hasColumn('reservations', 'wa_invoice_sent_at') ? 'wa_invoice_sent_at' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};