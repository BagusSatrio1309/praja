<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah unique constraint & index untuk performa
     */
    public function up(): void
    {
        Schema::table('jadwal', function (Blueprint $table) {
            // Unique: 1 pegawai tidak boleh punya 2 jadwal di tanggal yang sama
            $table->unique(['pegawai_no_id_card', 'tanggal'], 'unique_pegawai_tanggal');
            
            // Index untuk performa query filter by tanggal
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropUnique('unique_pegawai_tanggal');
            $table->dropIndex(['tanggal']);
        });
    }
};