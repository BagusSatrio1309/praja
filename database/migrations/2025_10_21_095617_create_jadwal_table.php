<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('pegawai_no_id_card');
            $table->date('tanggal');
            $table->foreignId('jenis_shift_id')->constrained('jenis_shift')->onDelete('cascade');
            $table->foreignId('kelompok_shift_id')->nullable()->constrained('kelompok_shift')->onDelete('set null');
            $table->timestamps();

            $table->foreign('pegawai_no_id_card')
                  ->references('no_id_card')->on('pegawais')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
