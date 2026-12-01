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
            $table->foreignId('peserta_id')
                ->constrained('peserta')
                ->onDelete('cascade');
            $table->foreignId('jadwal_id')
                ->constrained('jadwal')
                ->onDelete('cascade');
            $table->string('nama');
            $table->string('skuo_cabang', 100);
            $table->enum('status_kehadiran', ['Hadir', 'Tidak Hadir', 'Izin']);
            $table->timestamp('waktu_pengisian');
            $table->timestamps();

            // Unique constraint: satu peserta hanya bisa presensi sekali per jadwal
            $table->unique(['peserta_id', 'jadwal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
