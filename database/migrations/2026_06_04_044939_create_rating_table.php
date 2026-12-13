<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating', function (Blueprint $table) {
            $table->id('id_rating');
            $table->unsignedBigInteger('id_transaksi');
            $table->unsignedBigInteger('id_pelanggan');
            $table->tinyInteger('bintang')->unsigned(); // 1-5
            $table->timestamps();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');

            // Satu transaksi hanya bisa dirating sekali
            $table->unique(['id_transaksi', 'id_pelanggan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating');
    }
};