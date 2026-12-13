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
    Schema::table('detail_transaksi', function (Blueprint $table) {
        $table->dropForeign(['id_jenis']);
        $table->dropColumn(['id_jenis', 'jumlah', 'harga']);
        $table->string('jenis_sepatu')->after('id_layanan');
        $table->string('catatan')->nullable()->after('jenis_sepatu');
    });
}

public function down(): void
{
    Schema::table('detail_transaksi', function (Blueprint $table) {
        $table->unsignedBigInteger('id_jenis')->after('id_layanan');
        $table->integer('jumlah')->default(1);
        $table->decimal('harga', 10, 2);
        $table->dropColumn(['jenis_sepatu', 'catatan']);
    });
}
};
