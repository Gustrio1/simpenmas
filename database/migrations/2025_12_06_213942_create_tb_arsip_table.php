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
        Schema::create('tb_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->nullable()->constrained('tb_scopus_sinta')->onDelete('set NULL');
            $table->foreignId('dosen_id')->constrained('tb_dosen')->onDelete('cascade');
            $table->string('nama_jurnal');
            $table->string('judul_artikel');
            $table->enum('kategori', [
                'nasional_issn',
                'nasional_terakreditasi',
                'internasional',
                'internasional_terakreditasi'
            ]);
            $table->string('url_artikel', 500);
            $table->string('url_google_scholar', 500);
            $table->string('url_garuda', 500);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_arsip');
    }
};
