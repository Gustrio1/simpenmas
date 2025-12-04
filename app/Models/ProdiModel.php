<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProdiModel extends Model
{
    use HasFactory;
    protected $table = 'tb_prodi';
    protected $primaryKey = 'id';
    protected $fillable = [
        'fakultas_id',
        'nama_prodi'
    ];

    public function fakultas()
    {
        return $this->belongsTo(FakultasModel::class, 'fakultas_id');
    }
    public function prodi()
    {
        return $this->hasMany(DosenModel::class, 'fakultas_id');;
    }
}
