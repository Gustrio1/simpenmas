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
        Schema::create('tb_periode', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 20);
            $table->string('tahun_akademik', 10);
            $table->year('tahun_pelaksanaan');
            $table->integer('batch');
            $table->text('keterangan')->nullable();
            $table->dateTime('tgl_pengajuan_start');
            $table->dateTime('tgl_pengajuan_end');
            $table->dateTime('tgl_pengumuman');
            $table->dateTime('tgl_pelaksanaan_start');
            $table->dateTime('tgl_pelaksanaan_end');
            $table->dateTime('tgl_pelaporan_start');
            $table->dateTime('tgl_pelaporan_end');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_periode');
    }
};
