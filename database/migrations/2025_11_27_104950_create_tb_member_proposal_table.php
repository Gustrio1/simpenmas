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
        Schema::create('tb_member_proposal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penelitian_id')->constrained('tb_penelitian')->onDelete('cascade');
            $table->foreignId('dosen_id')->constrained('tb_dosen')->onDelete('cascade');
            $table->string('peran');
            $table->string('tugas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_member_proposal');
    }
};
