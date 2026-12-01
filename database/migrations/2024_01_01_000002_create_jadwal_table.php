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
            $table->string('nama_organisasi');
            $table->integer('mph_ke');
            $table->enum('mode', ['Online', 'Offline']);
            $table->date('tanggal');
            $table->string('hari', 20);
            $table->enum('status', ['Selesai', 'Belum'])->default('Belum');
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
