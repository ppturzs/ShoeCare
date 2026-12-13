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
    Schema::create('pembayaran', function (Blueprint $table) {
        $table->id('id_bayar');
        $table->unsignedBigInteger('id_transaksi');
        $table->unsignedBigInteger('id_pengelola');
        $table->date('tgl_bayar');
        $table->timestamps();

        $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
        $table->foreign('id_pengelola')->references('id_pengelola')->on('pengelola')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('pembayaran');
}
};
