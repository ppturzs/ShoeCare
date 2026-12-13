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
    Schema::create('detail_transaksi', function (Blueprint $table) {
        $table->id('id_detail');
        $table->unsignedBigInteger('id_transaksi');
        $table->unsignedBigInteger('id_layanan');
        $table->unsignedBigInteger('id_jenis');
        $table->integer('jumlah')->default(1);
        $table->decimal('harga', 10, 2);
        $table->decimal('subtotal', 10, 2);
        $table->timestamps();

        $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
        $table->foreign('id_layanan')->references('id_layanan')->on('layanan')->onDelete('cascade');
        $table->foreign('id_jenis')->references('id_jenis')->on('jenis_sepatu')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('detail_transaksi');
}
};
