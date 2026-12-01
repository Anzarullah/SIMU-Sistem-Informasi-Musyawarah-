<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor_urut');
            $table->string('skuo', 50)->unique();
            $table->string('amanah');
            $table->integer('urutan');
            $table->string('nama');
            $table->string('nama_lengkap');
            $table->string('keaktifan_pengurus', 100);
            $table->string('no_hp', 20)->nullable();
            $table->string('domisili')->nullable();
            $table->string('marhalah', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
