<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('transaksi', function (Blueprint $table) {
        $table->enum('jenis_pengiriman', ['antar', 'jemput', 'langsung'])->default('langsung')->after('status_pembayaran');
        $table->string('alamat_pengiriman')->nullable()->after('jenis_pengiriman');
        $table->datetime('jadwal_pengiriman')->nullable()->after('alamat_pengiriman');
    });
}

public function down(): void
{
    Schema::table('transaksi', function (Blueprint $table) {
        $table->dropColumn(['jenis_pengiriman', 'alamat_pengiriman', 'jadwal_pengiriman']);
    });
}
};
