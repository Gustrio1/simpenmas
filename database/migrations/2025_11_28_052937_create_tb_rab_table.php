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
        Schema::create('tb_rab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penelitian_id')->constrained('tb_penelitian')->onDelete('cascade');
            $table->string('komponen');
            $table->string('item');
            $table->string('satuan');
            $table->integer('volume');
            $table->decimal('harga', 15, 2);
            $table->decimal('total', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_rab');
    }
};
