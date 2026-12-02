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
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $table->foreignId('alumni_id')->constrained('alumnis')->cascadeOnDelete();
            $table->text('surat_lamaran')->nullable();
            $table->string('cv_path')->nullable();
            $table->enum('status', ['dikirim', 'diproses', 'wawancara', 'diterima', 'ditolak'])->default('dikirim');
            $table->text('catatan_perusahaan')->nullable();
            $table->timestamps();

            $table->unique(['lowongan_id', 'alumni_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
