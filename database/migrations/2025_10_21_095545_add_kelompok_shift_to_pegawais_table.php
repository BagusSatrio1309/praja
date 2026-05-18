<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->foreignId('kelompok_shift_id')->nullable()
                ->after('jabatan_id')
                ->constrained('kelompok_shift')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropForeign(['kelompok_shift_id']);
            $table->dropColumn('kelompok_shift_id');
        });
    }
};
