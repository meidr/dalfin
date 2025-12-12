<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembimbing_penguji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pembimbing1_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('pembimbing2_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('penguji1_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('penguji2_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sk_pembimbing')->nullable();
            $table->string('sk_penguji')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembimbing_penguji');
    }
};
