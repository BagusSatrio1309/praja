<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lemburs', function (Blueprint $table) {
            $table->id();
            $table->string('pegawai_no_id_card');
            $table->date('tanggal');
            $table->time('mulai_lembur')->nullable();
            $table->time('selesai_lembur')->nullable();
            $table->timestamps();

            $table->index(['pegawai_no_id_card']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lemburs');
    }
};
