<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipe', [
                'proposal', 
                'bab1', 
                'bab2', 
                'bab3', 
                'bab4', 
                'bab5',
                'draft_lengkap',
                'revisi',
                'naskah_final'
            ]);
            $table->string('nama_file');
            $table->string('path');
            $table->enum('status', ['pending', 'disetujui', 'revisi'])->default('pending');
            $table->text('catatan')->nullable();
            $table->foreignId('direview_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
