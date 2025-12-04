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
        Schema::create('tb_mitra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penelitian_id')->constrained('tb_penelitian')->onDelete('cascade');
            $table->string('mitra')->unllable();
            $table->string('nama_mitra')->nullable();
            $table->string('kepakaran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_mitra');
    }
};
