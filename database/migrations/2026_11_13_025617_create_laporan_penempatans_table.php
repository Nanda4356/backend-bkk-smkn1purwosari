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
        Schema::create('laporan_penempatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained('alumnis')->restrictOnDelete();
            $table->foreignId('perusahaan_id')->constrained('perusahaans')->restrictOnDelete();
            $table->foreignId('lamaran_id')->nullable()->constrained('lamarans')->nullOnDelete();
            $table->string('jabatan');
            $table->date('tanggal_mulai');
            $table->enum('status', ['bekerja', 'selesai', 'keluar'])->default('bekerja');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_penempatans');
    }
};
