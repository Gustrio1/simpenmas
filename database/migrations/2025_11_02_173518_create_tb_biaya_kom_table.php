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
        Schema::create('tb_biaya_kom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('tb_biaya_kel')->onDelete('cascade');
            $table->string('nama_komponen');
            $table->enum('status', ['publish', 'unpublish']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_biaya_kom');
    }
};
