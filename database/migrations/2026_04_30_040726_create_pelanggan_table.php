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
    Schema::create('pelanggan', function (Blueprint $table) {
        $table->id('id_pelanggan');
        $table->string('nama', 100);
        $table->string('email')->unique();
        $table->string('password');
        $table->string('alamat')->nullable();
        $table->string('no_telp', 15)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pelanggan');
}
};
