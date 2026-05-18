<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('no_id_card')->unique();
            $table->string('nama_pegawai');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedBigInteger('jabatan_id');
            $table->enum('hak_akses', ['1', '2'])->comment('1=admin, 2=pegawai');
            $table->string('photo')->nullable();
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('jabatan_id')->references('id')->on('jabatans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};