<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dcus', function (Blueprint $table) {
            // Ubah kolom enum status_hasil
            $table->enum('status_hasil', [
                'normal', 
                'waspada', 
                'peringatan', 
                'kritis', 
                'kritis_ekstrem'
            ])->default('normal')->change();
        });
    }

    public function down(): void
    {
        Schema::table('dcus', function (Blueprint $table) {
            // Balikin lagi ke enum lama
            $table->enum('status_hasil', [
                'normal', 
                'perlu_perhatian', 
                'tidak_layak_kerja'
            ])->default('normal')->change();
        });
    }
};
