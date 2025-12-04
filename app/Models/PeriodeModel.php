<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeriodeModel extends Model
{
    use HasFactory;

    protected $table = 'tb_periode';
    protected $primaryKey = 'id';
    protected $fillable = [
        'periode',
        'tahun_akademik',
        'tahun_pelaksanaan',
        'batch',
        'keterangan',
        'tgl_pengajuan_start',
        'tgl_pengajuan_end',
        'tgl_pengumuman',
        'tgl_pelaksanaan_start',
        'tgl_pelaksanaan_end',
        'tgl_pelaporan_start',
        'tgl_pelaporan_end',
        'status'
    ];

    public function penelitian()
    {
        return $this->hasMany(penelitianModel::class, 'periode_id');
    }
}
