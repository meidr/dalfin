<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('mahasiswa')->after('email');
            $table->string('nim_nip')->nullable()->after('role');
            $table->foreignId('prodi_id')->nullable()->after('nim_nip')->constrained('prodi')->nullOnDelete();
            $table->string('no_hp')->nullable()->after('prodi_id');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->string('foto')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['prodi_id']);
            $table->dropColumn(['role', 'nim_nip', 'prodi_id', 'no_hp', 'alamat', 'foto']);
        });
    }
};
