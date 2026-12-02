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
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->string('nisn', 10)->unique();
            $table->string('jurusan', 10);
            $table->unsignedSmallInteger('tahun');
            $table->string('telp')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'perlu_perbaikan'])->default('menunggu');
            $table->enum('sumber_data', ['admin', 'alumni'])->default('admin');
            $table->string('diverifikasi_oleh')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->text('catatan_perbaikan')->nullable();
            $table->string('diminta_oleh')->nullable();
            $table->timestamp('diminta_pada')->nullable();
            $table->string('cv_path')->nullable();
            $table->json('perubahan')->nullable();
            $table->timestamps();

            $table->foreign('jurusan')->references('kode')->on('jurusans')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
