<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dcus', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam');
            $table->string('pegawai_no_id_card'); // Foreign key ke tabel pegawais
            $table->integer('tekanan_darah_sistolik');
            $table->integer('tekanan_darah_diastolik');
            $table->decimal('suhu', 4, 1); // 99.9
            $table->integer('spo2'); // 95-100%
            $table->text('tindak_lanjut')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status_hasil', ['normal', 'perlu_perhatian', 'tidak_layak_kerja'])->default('normal');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('pegawai_no_id_card')->references('no_id_card')->on('pegawais')->onDelete('cascade');
            
            // Indexes
            $table->index(['tanggal', 'pegawai_no_id_card']);
            $table->index(['status_hasil']);
            $table->index(['pegawai_no_id_card']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dcus');
    }
};
