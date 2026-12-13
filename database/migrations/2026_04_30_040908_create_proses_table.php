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
    Schema::create('proses', function (Blueprint $table) {
        $table->id('id_proses');
        $table->unsignedBigInteger('id_transaksi');
        $table->unsignedBigInteger('id_teknisi');
        $table->enum('status', ['Antrian', 'Pencucian', 'Penjemuran', 'Selesai'])->default('Antrian');
        $table->timestamps();

        $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
        $table->foreign('id_teknisi')->references('id_teknisi')->on('teknisi')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('proses');
}
};
