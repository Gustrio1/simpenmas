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
        Schema::create('tb_dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('tb_prodi')->onDelete('cascade');
            $table->string('nidn')->unique();
            $table->string('nik')->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan', 'Lainnya']);
            $table->string('email')->unique();
            $table->string('no_hp');
            $table->string('jabatan_akademik');
            $table->string('jenjang_pendidikan');
            $table->text('alamat');
            $table->string('foto_dosen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_dosen');
    }
};
