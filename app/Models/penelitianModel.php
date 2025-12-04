<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class penelitianModel extends Model
{
    use HasFactory;
    protected $table = 'tb_penelitian';
    protected $primaryKey = 'id';
    protected $fillable = ['pengajuan_id', 'periode_id', 'judul_penelitian'];

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanModel::class, 'pengajuan_id');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeModel::class . 'periode_id');
    }
}
