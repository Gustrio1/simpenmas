<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipModel extends Model
{
    use HasFactory;
    protected $table = 'tb_arsip';
    protected $primaryKey = 'id';
    protected $fillable = [
        'arsip_id',
        'dosen_id',
        'nama_jurnal',
        'judul_artikel',
        'kategori',
        'url_artikel',
        'url_google_scholar',
        'url_garuda',
    ];

    public function kategorijurnal()
    {
        return $this->belongsTo(ScopusSintaModel::class, 'arsip_id');
    }

    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'dosen_id');
    }
}
