<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_skripsi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', [
                'pengajuan_judul',
                'judul_disetujui', 
                'pembimbing_ditentukan',
                'proposal_upload',
                'seminar_proposal',
                'bab_1_3',
                'bab_4_5',
                'draft_lengkap',
                'layak_ujian',
                'sidang',
                'revisi_pasca_sidang',
                'lulus'
            ])->default('pengajuan_judul');
            $table->integer('persentase')->default(0);
            $table->enum('status_kelulusan', ['belum', 'lulus', 'tidak_lulus'])->default('belum');
            $table->string('nilai_huruf')->nullable();
            $table->decimal('ipk', 3, 2)->nullable();
            $table->date('tanggal_lulus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_skripsi');
    }
};
