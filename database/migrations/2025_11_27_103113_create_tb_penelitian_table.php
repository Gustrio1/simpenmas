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
        Schema::create('tb_penelitian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('tb_jenis_pengajuan')->onDelete('cascade');
            $table->foreignId('periode_id')->constrained('tb_periode')->onDelete('cascade');
            $table->string('judul_penelitian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_penelitian');
    }
};
