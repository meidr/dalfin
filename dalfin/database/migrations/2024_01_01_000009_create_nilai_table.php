<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jadwal_ujian_id')->nullable()->constrained('jadwal_ujian')->nullOnDelete();
            $table->enum('jenis_penilai', ['pembimbing1', 'pembimbing2', 'penguji1', 'penguji2'])->default('pembimbing1');
            $table->decimal('nilai_presentasi', 5, 2)->nullable();
            $table->decimal('nilai_materi', 5, 2)->nullable();
            $table->decimal('nilai_sikap', 5, 2)->nullable();
            $table->decimal('nilai_total', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
