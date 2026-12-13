<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah kolom jadi VARCHAR sementara biar bebas update teks apa aja
        DB::statement("ALTER TABLE proses MODIFY COLUMN status VARCHAR(50)");

        // 2. Update data lama dengan aman
        DB::statement("UPDATE proses SET status = 'Antrian' WHERE status = 'diproses'");
        DB::statement("UPDATE proses SET status = 'Selesai' WHERE status = 'selesai'");

        // 3. Kunci kembali strukturnya menjadi ENUM dengan pilihan yang baru
        DB::statement("ALTER TABLE proses MODIFY COLUMN status ENUM('Antrian','Pencucian','Penjemuran','Selesai') DEFAULT 'Antrian'");
    }

    public function down(): void
    {
        // 1. Ubah ke VARCHAR sementara untuk rollback
        DB::statement("ALTER TABLE proses MODIFY COLUMN status VARCHAR(50)");

        // 2. Kembalikan data ke nilai semula
        DB::statement("UPDATE proses SET status = 'diproses' WHERE status = 'Antrian'");
        DB::statement("UPDATE proses SET status = 'selesai' WHERE status = 'Selesai'");

        // 3. Kembalikan struktur ENUM seperti awal sebelum tabel diutak-atik
        DB::statement("ALTER TABLE proses MODIFY COLUMN status ENUM('diproses','selesai') DEFAULT 'diproses'");
    }
};