<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_id');
            $table->string('pegawai_no_id_card');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->enum('status_kehadiran', ['hadir', 'terlambat', 'izin', 'sakit', 'tanpa_keterangan', 'cuti', 'dinas']);
            $table->text('keterangan')->nullable(); // KOLOM BARU
            $table->timestamps();

            // Foreign Keys
            $table->foreign('jadwal_id')
                  ->references('id')
                  ->on('jadwal')
                  ->onDelete('cascade');
            
            $table->foreign('pegawai_no_id_card')
                  ->references('no_id_card')
                  ->on('pegawais')
                  ->onDelete('cascade');

            // Indexes
            $table->index('tanggal');
            $table->index(['pegawai_no_id_card', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};