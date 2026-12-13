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
    Schema::create('teknisi', function (Blueprint $table) {
        $table->id('id_teknisi');
        $table->string('nama', 100);
        $table->string('no_hp', 15);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('teknisi');
}
};
