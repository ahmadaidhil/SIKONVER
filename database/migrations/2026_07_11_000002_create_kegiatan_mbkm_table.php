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
        Schema::create('kegiatan_mbkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_program')->comment('Nama Program MBKM');
            $table->string('nama_mitra')->comment('Nama Perusahaan / Mitra');
            $table->string('posisi')->comment('Posisi / Peran');
            $table->integer('jumlah_sks')->default(0)->comment('Jumlah SKS yang diajukan');
            $table->text('deskripsi_kegiatan')->comment('Deskripsi kegiatan / silabus');
            $table->string('file_path')->nullable()->comment('Path to uploaded file');
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_mbkm');
    }
};
