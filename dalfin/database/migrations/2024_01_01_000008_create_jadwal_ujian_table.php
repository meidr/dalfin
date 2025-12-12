<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['seminar_proposal', 'sidang_skripsi', 'sidang_thesis'])->default('seminar_proposal');
            $table->datetime('tanggal_waktu');
            $table->string('ruang')->nullable();
            $table->enum('status', ['dijadwalkan', 'selesai', 'ditunda', 'dibatalkan'])->default('dijadwalkan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_ujian');
    }
};
