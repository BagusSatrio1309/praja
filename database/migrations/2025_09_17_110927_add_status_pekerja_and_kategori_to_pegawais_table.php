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
        Schema::table('pegawais', function (Blueprint $table) {
            // Menambahkan kolom status_pekerja setelah nama_pegawai
            $table->enum('status_pekerja', ['shift', 'non_shift'])->after('nama_pegawai');
            
            // Menambahkan kolom kategori_pekerjaan setelah jabatan_id (nullable)
            $table->string('kategori_pekerjaan')->nullable()->after('jabatan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn(['status_pekerja', 'kategori_pekerjaan']);
        });
    }
};