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
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id('id_transaksi');
        $table->unsignedBigInteger('id_pelanggan');
        $table->unsignedBigInteger('id_pengelola');
        $table->date('tgl_transaksi');
        $table->decimal('total_bayar', 10, 2)->default(0);
        $table->enum('status_pembayaran', ['Belum Bayar', 'Lunas'])->default('Belum Bayar');
        $table->timestamps();

        $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
        $table->foreign('id_pengelola')->references('id_pengelola')->on('pengelola')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('transaksi');
}
};
