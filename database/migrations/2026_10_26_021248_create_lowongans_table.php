<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->nullable->constrained('perusahaans')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('persyaratan')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('tipe', ['penuh_waktu', 'paruh_waktu', 'magang', 'kontrak'])->default('penuh_waktu');
            $table->unsignedInteger('gaji_min')->nullable();
            $table->unsignedInteger('gaji_maks')->nullable();
            $table->unsignedSmallInteger('kuota')->nullable();
            $table->date('batas_lamaran');
            $table->enum('status', ['draft', 'dibuka', 'ditutup'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
